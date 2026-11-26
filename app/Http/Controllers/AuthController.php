<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'telephone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:utilisateurs,email'],
            'adresse' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'adresse.required' => 'L\'adresse est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        $user = User::create([
            'nom' => trim($validated['nom']),
            'prenom' => trim($validated['prenom']),
            'name' => trim($validated['prenom'] . ' ' . $validated['nom']),
            'telephone' => trim($validated['telephone']),
            'email' => strtolower(trim($validated['email'])),
            'adresse' => trim($validated['adresse']),
            'role' => User::ROLE_USER,
            'is_blocked' => false,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('client.dashboard'))
            ->with('success', "Bienvenue {$user->display_name} ! Votre compte a été créé avec succès.");
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Veuillez saisir votre adresse email.',
            'password.required' => 'Veuillez saisir votre mot de passe.',
        ]);

        $user = User::query()->where('email', strtolower(trim($credentials['email'])))->first();

        if ($user && $user->is_blocked) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Votre compte est bloqué par l\'administration.']);
        }

        if ($user && $user->password === null) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Ce compte utilise la connexion Google. Cliquez sur « Continuer avec Google ».']);
        }

        if (! Auth::attempt([
            'email' => strtolower(trim($credentials['email'])),
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Identifiants incorrects.']);
        }

        $request->session()->regenerate();
        $authenticated = Auth::user();

        if ($authenticated->isSuperAdmin()) {
            return redirect()->intended(route('super-admin.dashboard'))
                ->with('success', "Connecté en tant que Super Admin ({$authenticated->display_name}).");
        }

        if ($authenticated->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', "Connecté en tant qu'Admin ({$authenticated->display_name}).");
        }

        return redirect()->intended(route('home'))
            ->with('success', "Bonjour {$authenticated->display_name}, vous êtes connecté(e).");
    }

    public function redirectToGoogle(): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')->withErrors([
                'google' => 'La connexion Google OAuth nécessite la configuration de GOOGLE_CLIENT_ID et GOOGLE_CLIENT_SECRET dans le fichier .env.',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')->withErrors([
                'google' => 'La connexion Google OAuth n\'est pas encore configurée dans .env.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable) {
            return redirect()->route('login')->withErrors([
                'google' => 'Impossible de finaliser l\'authentification Google. Veuillez réessayer.',
            ]);
        }

        $email = strtolower((string) $googleUser->getEmail());
        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            if ($user->is_blocked) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Votre compte est bloqué par l\'administration.',
                ]);
            }

            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        } else {
            $fullName = trim((string) $googleUser->getName());
            $parts = preg_split('/\s+/', $fullName, 2);
            $prenom = $parts[0] ?? 'Client';
            $nom = $parts[1] ?? '';

            $user = User::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'name' => $fullName ?: $email,
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'role' => User::ROLE_USER,
                'is_blocked' => false,
                'email_verified_at' => now(),
                'password' => null,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('success', "Bonjour {$user->display_name}, connexion avec Google réussie.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Vous avez été déconnecté(e).');
    }
}
