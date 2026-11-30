<?php

namespace App\Http\Controllers;

use App\Models\ClientMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\RepairAppointment;
use App\Models\User;
use App\Models\Visitor;
use App\Models\WarrantyClaim;
use App\Services\ImageDataUriService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'visitors_count' => Visitor::query()->count(),
                'users_count' => User::query()->where('role', User::ROLE_USER)->count(),
                'blocked_users_count' => User::query()->where('is_blocked', true)->count(),
                'products_count' => Product::query()->count(),
                'orders_pending' => Order::query()->where('status', Order::STATUS_PENDING)->count(),
                'orders_total' => Order::query()->count(),
                'repairs_pending' => RepairAppointment::query()->where('status', RepairAppointment::STATUS_PENDING)->count(),
                'warranties_pending' => WarrantyClaim::query()->where('status', WarrantyClaim::STATUS_PENDING)->count(),
                'messages_open' => ClientMessage::query()->where('status', ClientMessage::STATUS_OPEN)->count(),
            ],
            'recentOrders' => Order::query()->with(['user', 'handler'])->latest()->limit(5)->get(),
            'recentRepairs' => RepairAppointment::query()->with(['user', 'handler'])->latest()->limit(5)->get(),
            'recentWarranties' => WarrantyClaim::query()->with(['user', 'handler'])->latest()->limit(5)->get(),
        ]);
    }

    public function visitors(Request $request): View
    {
        $visitors = Visitor::query()
            ->with('user')
            ->latest('visited_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.visitors', compact('visitors'));
    }

    public function users(Request $request): View
    {
        $query = User::query()->withCount(['orders', 'repairAppointments', 'warrantyClaims']);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('telephone', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function toggleBlockUser(User $user): RedirectResponse
    {
        $actor = Auth::user();

        if ($user->id === $actor->id) {
            return back()->withErrors(['user' => 'Vous ne pouvez pas bloquer votre propre compte.']);
        }

        if ($user->isSuperAdmin()) {
            return back()->withErrors(['user' => 'Impossible de bloquer un Super Admin.']);
        }

        if ($user->isAdmin() && ! $actor->isSuperAdmin()) {
            return back()->withErrors(['user' => 'Seul le Super Admin peut bloquer un compte Admin.']);
        }

        $newBlockedState = ! $user->is_blocked;
        $user->update(['is_blocked' => $newBlockedState]);

        $actionLabel = $newBlockedState ? 'Blocage utilisateur' : 'Déblocage utilisateur';
        NotificationService::logAdminAction(
            $actor,
            $actionLabel,
            User::class,
            $user->id,
            null,
            "{$actionLabel} pour {$user->display_name} ({$user->email})."
        );

        return back()->with('success', $newBlockedState
            ? "L'utilisateur {$user->display_name} a été bloqué."
            : "L'utilisateur {$user->display_name} a été débloqué.");
    }

    public function orders(): View
    {
        $orders = Order::query()
            ->with(['user', 'product', 'handler'])
            ->latest()
            ->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,rejected,completed'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $actor = Auth::user();
        $previousStatus = $order->status;
        $newStatus = $validated['status'];

        if (
            $newStatus === Order::STATUS_CONFIRMED
            && $previousStatus !== Order::STATUS_CONFIRMED
            && $order->product
            && $order->product->stock >= $order->quantity
        ) {
            $order->product->decrement('stock', $order->quantity);
        }

        $order->update([
            'status' => $newStatus,
            'admin_note' => $validated['admin_note'] ?? $order->admin_note,
            'handled_by' => $actor->id,
            'handled_at' => now(),
        ]);

        $notificationMessage = null;
        if ($newStatus === Order::STATUS_CONFIRMED) {
            $deliveryInfo = $order->delivery_mode === Order::DELIVERY_HOME
                ? "Livraison prévue à : {$order->delivery_address}."
                : 'Vous pouvez passer récupérer votre produit dans nos locaux.';
            $noteSuffix = $order->admin_note ? " Note : {$order->admin_note}" : '';
            $notificationMessage = "Bonjour {$order->user->display_name}, votre commande {$order->reference} ({$order->product_name}) a été confirmée ! {$deliveryInfo}{$noteSuffix}";

            NotificationService::notifyUser(
                $order->user,
                'order_confirmed',
                "Commande {$order->reference} confirmée",
                $notificationMessage,
                Order::class,
                $order->id,
                $actor
            );
        } elseif ($newStatus === Order::STATUS_REJECTED) {
            $reason = $order->admin_note ? " Motif : {$order->admin_note}" : '';
            $notificationMessage = "Bonjour {$order->user->display_name}, votre commande {$order->reference} ({$order->product_name}) n'a pas pu être confirmée.{$reason}";

            NotificationService::notifyUser(
                $order->user,
                'order_rejected',
                "Commande {$order->reference} refusée",
                $notificationMessage,
                Order::class,
                $order->id,
                $actor
            );
        } elseif ($newStatus === Order::STATUS_COMPLETED) {
            $notificationMessage = "Bonjour {$order->user->display_name}, votre commande {$order->reference} ({$order->product_name}) est maintenant clôturée / livrée. Merci pour votre confiance !";

            NotificationService::notifyUser(
                $order->user,
                'order_completed',
                "Commande {$order->reference} clôturée",
                $notificationMessage,
                Order::class,
                $order->id,
                $actor
            );
        }

        NotificationService::logAdminAction(
            $actor,
            "Mise à jour commande ({$order->status_label})",
            Order::class,
            $order->id,
            $notificationMessage,
            "Commande {$order->reference} — Client : {$order->customer_name}"
        );

        return back()->with('success', "Statut de la commande {$order->reference} mis à jour ({$order->status_label}).");
    }

    public function repairs(): View
    {
        $repairs = RepairAppointment::query()
            ->with(['user', 'handler'])
            ->latest()
            ->paginate(20);

        return view('admin.repairs', compact('repairs'));
    }

    public function updateRepairStatus(Request $request, RepairAppointment $repair): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,rejected,completed'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $actor = Auth::user();
        $newStatus = $validated['status'];

        $repair->update([
            'status' => $newStatus,
            'admin_note' => $validated['admin_note'] ?? $repair->admin_note,
            'handled_by' => $actor->id,
            'handled_at' => now(),
        ]);

        $notificationMessage = null;
        if ($newStatus === RepairAppointment::STATUS_CONFIRMED) {
            $noteSuffix = $repair->admin_note ? " Précision : {$repair->admin_note}" : '';
            $notificationMessage = "Bonjour {$repair->user->display_name}, veuillez venir auprès de nos locaux pour qu'on puisse vous rendre service dans les meilleures conditions. (Rendez-vous {$repair->reference} — {$repair->machine_brand}, dépôt le {$repair->drop_off_date->format('d/m/Y')}).{$noteSuffix}";

            NotificationService::notifyUser(
                $repair->user,
                'repair_confirmed',
                "Rendez-vous réparation {$repair->reference} confirmé",
                $notificationMessage,
                RepairAppointment::class,
                $repair->id,
                $actor
            );
        } elseif ($newStatus === RepairAppointment::STATUS_REJECTED) {
            $reason = $repair->admin_note ? " Motif : {$repair->admin_note}" : '';
            $notificationMessage = "Bonjour {$repair->user->display_name}, votre demande de rendez-vous de réparation {$repair->reference} n'a pas été retenue.{$reason}";

            NotificationService::notifyUser(
                $repair->user,
                'repair_rejected',
                "Rendez-vous réparation {$repair->reference} refusé",
                $notificationMessage,
                RepairAppointment::class,
                $repair->id,
                $actor
            );
        } elseif ($newStatus === RepairAppointment::STATUS_COMPLETED) {
            $notificationMessage = "Bonjour {$repair->user->display_name}, la réparation de votre machine ({$repair->machine_brand} — {$repair->reference}) est terminée ! Vous pouvez venir la récupérer dans nos locaux.";

            NotificationService::notifyUser(
                $repair->user,
                'repair_completed',
                "Réparation {$repair->reference} terminée",
                $notificationMessage,
                RepairAppointment::class,
                $repair->id,
                $actor
            );
        }

        NotificationService::logAdminAction(
            $actor,
            "Réponse rendez-vous réparation ({$repair->status_label})",
            RepairAppointment::class,
            $repair->id,
            $notificationMessage,
            "Réparation {$repair->reference} — {$repair->machine_brand}"
        );

        return back()->with('success', "Rendez-vous {$repair->reference} mis à jour ({$repair->status_label}).");
    }

    public function warranties(): View
    {
        $warranties = WarrantyClaim::query()
            ->with(['user', 'handler'])
            ->latest()
            ->paginate(20);

        return view('admin.warranties', compact('warranties'));
    }

    public function updateWarrantyStatus(Request $request, WarrantyClaim $claim): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,rejected'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $actor = Auth::user();
        $newStatus = $validated['status'];

        $claim->update([
            'status' => $newStatus,
            'admin_note' => $validated['admin_note'] ?? $claim->admin_note,
            'handled_by' => $actor->id,
            'handled_at' => now(),
        ]);

        $notificationMessage = null;
        if ($newStatus === WarrantyClaim::STATUS_CONFIRMED) {
            $noteSuffix = $claim->admin_note ? " Détails du rendez-vous : {$claim->admin_note}" : '';
            $notificationMessage = "Bonjour {$claim->user->display_name}, votre réclamation sous garantie ({$claim->reference} — {$claim->machine_brand}) a été acceptée. Vous avez un rendez-vous dans nos locaux avec votre machine et votre facture originale.{$noteSuffix}";

            NotificationService::notifyUser(
                $claim->user,
                'warranty_confirmed',
                "Rendez-vous garantie {$claim->reference} accepté",
                $notificationMessage,
                WarrantyClaim::class,
                $claim->id,
                $actor
            );
        } elseif ($newStatus === WarrantyClaim::STATUS_REJECTED) {
            $noteSuffix = $claim->admin_note ? " ({$claim->admin_note})" : '';
            $notificationMessage = "Désolé, mais ces informations ne nous conviennent pas.{$noteSuffix}";

            NotificationService::notifyUser(
                $claim->user,
                'warranty_rejected',
                "Réclamation garantie {$claim->reference} refusée",
                $notificationMessage,
                WarrantyClaim::class,
                $claim->id,
                $actor
            );
        }

        NotificationService::logAdminAction(
            $actor,
            "Réponse réclamation garantie ({$claim->status_label})",
            WarrantyClaim::class,
            $claim->id,
            $notificationMessage,
            "Réclamation {$claim->reference} — {$claim->machine_brand}"
        );

        return back()->with('success', "Réclamation {$claim->reference} mise à jour ({$claim->status_label}).");
    }

    public function products(): View
    {
        $products = Product::query()->with('creator')->latest()->paginate(15);

        return view('admin.products', compact('products'));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $imagePath = $this->resolveProductImage($request, null);

        $product = Product::create([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['name']),
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'created_by' => Auth::id(),
        ]);

        NotificationService::logAdminAction(
            Auth::user(),
            'Ajout produit',
            Product::class,
            $product->id,
            null,
            "Produit ajouté : {$product->name} ({$product->price} FCFA)"
        );

        return back()->with('success', "Produit « {$product->name} » ajouté avec succès.");
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $imagePath = $this->resolveProductImage($request, $product->image_path);

        $product->update([
            ...$validated,
            'image_path' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        NotificationService::logAdminAction(
            Auth::user(),
            'Modification produit',
            Product::class,
            $product->id,
            null,
            "Produit modifié : {$product->name}"
        );

        return back()->with('success', "Produit « {$product->name} » mis à jour.");
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        $name = $product->name;
        $id = $product->id;

        if ($product->image_path && ! Str::startsWith($product->image_path, ['http://', 'https://', '/', 'data:'])) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        NotificationService::logAdminAction(
            Auth::user(),
            'Suppression produit',
            Product::class,
            $id,
            null,
            "Produit supprimé : {$name}"
        );

        return back()->with('success', "Produit « {$name} » supprimé.");
    }

    public function messages(): View
    {
        $messages = ClientMessage::query()
            ->with(['user', 'replier'])
            ->latest()
            ->paginate(20);

        return view('admin.messages', compact('messages'));
    }

    public function replyMessage(Request $request, ClientMessage $clientMessage): RedirectResponse
    {
        $validated = $request->validate([
            'admin_reply' => ['required', 'string', 'max:2000'],
        ]);

        $actor = Auth::user();
        $replyText = trim($validated['admin_reply']);

        $clientMessage->update([
            'status' => ClientMessage::STATUS_REPLIED,
            'admin_reply' => $replyText,
            'replied_by' => $actor->id,
            'replied_at' => now(),
        ]);

        if ($clientMessage->user) {
            NotificationService::notifyUser(
                $clientMessage->user,
                'message_reply',
                "Réponse à votre message : {$clientMessage->subject}",
                $replyText,
                ClientMessage::class,
                $clientMessage->id,
                $actor
            );
        }

        NotificationService::logAdminAction(
            $actor,
            'Réponse message client',
            ClientMessage::class,
            $clientMessage->id,
            $replyText,
            "Sujet : {$clientMessage->subject} — Client : {$clientMessage->sender_name}"
        );

        return back()->with('success', 'Réponse envoyée au client et enregistrée.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:190'],
            'category' => ['required', 'string', 'max:80'],
            'brand' => ['nullable', 'string', 'max:80'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'warranty_months' => ['required', 'integer', 'min:0', 'max:120'],
            'short_description' => ['required', 'string', 'max:1500'],
            'specifications' => ['nullable', 'string', 'max:2000'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function resolveProductImage(Request $request, ?string $currentPath): ?string
    {
        if ($request->hasFile('image_file')) {
            if ($currentPath && ! Str::startsWith($currentPath, ['http://', 'https://', '/', 'data:'])) {
                Storage::disk('public')->delete($currentPath);
            }

            return ImageDataUriService::toDataUri($request->file('image_file'));
        }

        if ($request->filled('image_url')) {
            return trim((string) $request->input('image_url'));
        }

        return $currentPath;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'produit';
        $slug = $base;
        $counter = 2;

        while (Product::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
