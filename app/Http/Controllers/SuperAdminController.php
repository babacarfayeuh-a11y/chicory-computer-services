<?php

namespace App\Http\Controllers;

use App\Models\AdminActivityLog;
use App\Models\ClientMessage;
use App\Models\Order;
use App\Models\RepairAppointment;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\WarrantyClaim;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $logsQuery = AdminActivityLog::query()->with('admin')->latest();

        if ($adminId = $request->query('admin_id')) {
            $logsQuery->where('admin_id', $adminId);
        }

        $adminLogs = $logsQuery->paginate(20, ['*'], 'logs_page')->withQueryString();
        $orders = Order::query()->with(['user', 'handler', 'product'])->latest()->paginate(15, ['*'], 'orders_page')->withQueryString();
        $clientMessages = ClientMessage::query()->with(['user', 'replier'])->latest()->paginate(15, ['*'], 'messages_page')->withQueryString();
        $repairs = RepairAppointment::query()->with(['user', 'handler'])->latest()->limit(15)->get();
        $warranties = WarrantyClaim::query()->with(['user', 'handler'])->latest()->limit(15)->get();
        $admins = User::query()->whereIn('role', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])->get();

        return view('super_admin.dashboard', compact(
            'adminLogs',
            'orders',
            'clientMessages',
            'repairs',
            'warranties',
            'admins'
        ));
    }

    public function admins(): View
    {
        $staff = User::query()
            ->whereIn('role', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])
            ->latest()
            ->get();

        $clients = User::query()
            ->where('role', User::ROLE_USER)
            ->orderBy('name')
            ->get();

        return view('super_admin.admins', compact('staff', 'clients'));
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'telephone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:190', 'unique:utilisateurs,email'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $admin = User::create([
            'nom' => trim($validated['nom']),
            'prenom' => trim($validated['prenom']),
            'name' => trim($validated['prenom'] . ' ' . $validated['nom']),
            'telephone' => trim($validated['telephone']),
            'email' => strtolower(trim($validated['email'])),
            'adresse' => $validated['adresse'] ?? 'Locaux Chicory Computer Service',
            'role' => User::ROLE_ADMIN,
            'is_blocked' => false,
            'password' => Hash::make($validated['password']),
        ]);

        NotificationService::logAdminAction(
            Auth::user(),
            'Création compte Admin',
            User::class,
            $admin->id,
            null,
            "Nouvel admin créé : {$admin->display_name} ({$admin->email})"
        );

        return back()->with('success', "Compte Admin créé pour {$admin->display_name}.");
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        if ($user->isSuperAdmin()) {
            return back()->withErrors(['role' => 'Le rôle du Super Admin ne peut pas être modifié ici.']);
        }

        $user->update(['role' => $validated['role']]);

        NotificationService::logAdminAction(
            Auth::user(),
            'Modification rôle utilisateur',
            User::class,
            $user->id,
            null,
            "Rôle de {$user->display_name} changé vers {$validated['role']}"
        );

        return back()->with('success', "Le rôle de {$user->display_name} a été mis à jour.");
    }

    public function settings(): View
    {
        $settings = SiteSetting::current();

        return view('super_admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'address' => ['required', 'string', 'max:255'],
            'city_country' => ['required', 'string', 'max:120'],
            'opening_hours' => ['required', 'string', 'max:150'],
            'phone_call' => ['required', 'string', 'max:40'],
            'whatsapp_number' => ['required', 'string', 'max:40'],
            'contact_email' => ['required', 'email', 'max:150'],
            'tiktok_url' => ['required', 'url', 'max:255'],
            'facebook_url' => ['required', 'url', 'max:255'],
            'maps_embed_url' => ['nullable', 'string', 'max:1000'],
            'maps_directions_url' => ['required', 'url', 'max:500'],
        ]);

        $settings = SiteSetting::query()->first();
        if ($settings) {
            $settings->update($validated);
        } else {
            SiteSetting::create($validated);
        }

        Cache::forget('ccs_site_settings');

        NotificationService::logAdminAction(
            Auth::user(),
            'Mise à jour paramètres du site',
            SiteSetting::class,
            1,
            null,
            'Localisation, téléphone et réseaux sociaux mis à jour.'
        );

        return back()->with('success', 'Paramètres et localisation du site mis à jour.');
    }
}
