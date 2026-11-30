<?php

namespace App\Http\Controllers;

use App\Models\ClientMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\RepairAppointment;
use App\Models\UserNotification;
use App\Models\WarrantyClaim;
use App\Services\ImageDataUriService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClientServiceController extends Controller
{
    public function orderForm(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('services.order', [
            'product' => $product,
            'user' => Auth::user(),
        ]);
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:produits,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'delivery_mode' => ['required', 'in:livraison,sur_place'],
            'delivery_address' => ['nullable', 'required_if:delivery_mode,livraison', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'delivery_address.required_if' => 'Veuillez indiquer votre adresse de livraison.',
        ]);

        $product = Product::query()->where('is_active', true)->findOrFail($validated['product_id']);

        if ($product->stock > 0 && $validated['quantity'] > $product->stock) {
            return back()->withInput()->withErrors([
                'quantity' => "Stock disponible insuffisant ({$product->stock} unité(s) restante(s)).",
            ]);
        }

        $quantity = (int) $validated['quantity'];
        $unitPrice = (float) $product->price;

        $order = Order::create([
            'reference' => 'CMD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_info' => $product->order_summary,
            'unit_price' => $unitPrice,
            'quantity' => $quantity,
            'total_price' => $unitPrice * $quantity,
            'customer_name' => trim($validated['customer_name']),
            'customer_phone' => trim($validated['customer_phone']),
            'delivery_mode' => $validated['delivery_mode'],
            'delivery_address' => $validated['delivery_mode'] === Order::DELIVERY_HOME
                ? trim((string) $validated['delivery_address'])
                : 'Récupération sur place — Locaux Chicory Computer Service',
            'notes' => $validated['notes'] ?? null,
            'status' => Order::STATUS_PENDING,
        ]);

        return redirect()->route('client.dashboard')
            ->with('success', "Votre commande {$order->reference} a bien été enregistrée ! Vous recevrez une notification dès confirmation.");
    }

    public function repairForm(): View
    {
        return view('services.repair', [
            'user' => Auth::user(),
        ]);
    }

    public function storeRepair(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'machine_brand' => ['required', 'string', 'max:120'],
            'problem_title' => ['required', 'string', 'max:190'],
            'drop_off_date' => ['required', 'date', 'after_or_equal:today'],
            'problem_description' => ['required', 'string', 'max:2000'],
        ], [
            'machine_brand.required' => 'La marque de la machine est obligatoire.',
            'problem_title.required' => 'Le problème de la machine est obligatoire.',
            'drop_off_date.required' => 'La date de dépôt est obligatoire.',
            'drop_off_date.after_or_equal' => 'La date de dépôt doit être aujourd\'hui ou une date future.',
            'problem_description.required' => 'La description du problème est obligatoire.',
        ]);

        $repair = RepairAppointment::create([
            'reference' => 'REP-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => Auth::id(),
            'machine_brand' => trim($validated['machine_brand']),
            'problem_title' => trim($validated['problem_title']),
            'drop_off_date' => $validated['drop_off_date'],
            'problem_description' => trim($validated['problem_description']),
            'status' => RepairAppointment::STATUS_PENDING,
        ]);

        return redirect()->route('client.dashboard')
            ->with('success', "Votre rendez-vous de réparation {$repair->reference} a été enregistré. Vous serez notifié(e) dès sa confirmation.");
    }

    public function warrantyForm(): View
    {
        return view('services.warranty', [
            'user' => Auth::user(),
        ]);
    }

    public function storeWarranty(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'machine_brand' => ['required', 'string', 'max:120'],
            'processor' => ['required', 'string', 'max:120'],
            'ram' => ['required', 'string', 'max:80'],
            'storage_disk' => ['required', 'string', 'max:100'],
            'sale_date' => ['required', 'date', 'before_or_equal:today'],
            'invoice_photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'machine_brand.required' => 'La marque de la machine est obligatoire.',
            'processor.required' => 'Le processeur est obligatoire.',
            'ram.required' => 'La capacité RAM est obligatoire.',
            'storage_disk.required' => 'Le disque de stockage est obligatoire.',
            'sale_date.required' => 'La date de vente est obligatoire.',
            'sale_date.before_or_equal' => 'La date de vente ne peut pas être dans le futur.',
            'invoice_photo.required' => 'La photo de la facture est obligatoire.',
        ]);

        $path = ImageDataUriService::toDataUri($request->file('invoice_photo'), 1200, 82);

        $claim = WarrantyClaim::create([
            'reference' => 'GAR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => Auth::id(),
            'machine_brand' => trim($validated['machine_brand']),
            'processor' => trim($validated['processor']),
            'ram' => trim($validated['ram']),
            'storage_disk' => trim($validated['storage_disk']),
            'sale_date' => $validated['sale_date'],
            'invoice_photo_path' => $path,
            'status' => WarrantyClaim::STATUS_PENDING,
        ]);

        return redirect()->route('client.dashboard')
            ->with('success', "Votre réclamation garantie {$claim->reference} a été transmise avec la facture.");
    }

    public function storeMessage(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'sender_name' => [$user ? 'nullable' : 'required', 'string', 'max:120'],
            'sender_email' => [$user ? 'nullable' : 'required', 'email', 'max:190'],
            'sender_phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        ClientMessage::create([
            'user_id' => $user?->id,
            'sender_name' => $user ? $user->display_name : trim((string) $validated['sender_name']),
            'sender_email' => $user ? $user->email : strtolower(trim((string) $validated['sender_email'])),
            'sender_phone' => $validated['sender_phone'] ?? $user?->telephone,
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'status' => ClientMessage::STATUS_OPEN,
        ]);

        return back()->with('success', 'Votre message a bien été envoyé à Chicory Computer Service.');
    }

    public function dashboard(): View
    {
        $user = Auth::user();

        return view('client.dashboard', [
            'user' => $user,
            'orders' => $user->orders()->with('product')->latest()->get(),
            'repairs' => $user->repairAppointments()->latest()->get(),
            'warranties' => $user->warrantyClaims()->latest()->get(),
            'notifications' => $user->appNotifications()->with('sender')->latest()->get(),
            'messages' => $user->clientMessages()->with('replier')->latest()->get(),
        ]);
    }

    public function markNotificationRead(UserNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === Auth::id(), 403);

        if (! $notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return back();
    }

    public function markAllNotificationsRead(): RedirectResponse
    {
        UserNotification::query()
            ->where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Toutes vos notifications ont été marquées comme lues.');
    }
}
