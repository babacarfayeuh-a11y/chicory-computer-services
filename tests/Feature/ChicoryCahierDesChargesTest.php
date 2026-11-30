<?php

namespace Tests\Feature;

use App\Models\AdminActivityLog;
use App\Models\ClientMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\RepairAppointment;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\Visitor;
use App\Models\WarrantyClaim;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChicoryCahierDesChargesTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name' => 'HP EliteBook 840 G9',
            'slug' => 'hp-elitebook-840-g9',
            'category' => 'Ordinateurs portables',
            'brand' => 'HP',
            'price' => 450000,
            'stock' => 5,
            'short_description' => 'Ultrabook pro rapide.',
            'specifications' => 'Core i7 • 16 Go RAM • SSD 512 Go',
            'warranty_months' => 12,
            'is_featured' => true,
            'is_active' => true,
        ], $overrides));
    }

    public function test_public_pages_display_products_location_social_and_log_visitors(): void
    {
        $product = $this->createProduct();

        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee('Chicory Computer Service');
        $homeResponse->assertSee('TikTok');
        $homeResponse->assertSee('Facebook');
        $homeResponse->assertSee('WhatsApp');
        $homeResponse->assertSee('Localisation');

        $detailResponse = $this->get(route('products.show', $product));
        $detailResponse->assertOk();
        $detailResponse->assertSee('HP EliteBook 840 G9');
        $detailResponse->assertSee('Core i7');

        $this->assertGreaterThanOrEqual(1, Visitor::query()->count());
    }

    public function test_guest_must_authenticate_before_ordering_repair_or_warranty(): void
    {
        $product = $this->createProduct();

        $this->get(route('orders.create', $product))->assertRedirect(route('login'));
        $this->get(route('repairs.create'))->assertRedirect(route('login'));
        $this->get(route('warranties.create'))->assertRedirect(route('login'));
    }

    public function test_user_can_register_and_order_with_auto_filled_product_info_and_receive_confirmation_notification(): void
    {
        $product = $this->createProduct();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'prenom' => 'Chef', 'nom' => 'Atelier']);

        $registerResponse = $this->post(route('register.post'), [
            'nom' => 'Ndiaye',
            'prenom' => 'Awa',
            'telephone' => '+221771112233',
            'email' => 'awa@example.com',
            'adresse' => 'Dakar Plateau',
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
        ]);
        $registerResponse->assertRedirect(route('client.dashboard'));
        $this->assertAuthenticated();

        $client = User::query()->where('email', 'awa@example.com')->firstOrFail();

        // Le formulaire de commande affiche automatiquement le nom et les infos du produit
        $orderPage = $this->get(route('orders.create', $product));
        $orderPage->assertOk();
        $orderPage->assertSee($product->name);
        $orderPage->assertSee($product->order_summary);

        $this->post(route('orders.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'customer_name' => 'Awa Ndiaye',
            'customer_phone' => '+221771112233',
            'delivery_mode' => 'livraison',
            'delivery_address' => 'Dakar Plateau, Rue 10',
        ])->assertRedirect(route('client.dashboard'));

        $order = Order::query()->firstOrFail();
        $this->assertSame($product->name, $order->product_name);
        $this->assertSame($product->order_summary, $order->product_info);

        // Admin confirme la commande -> notification automatique + journalisation
        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'status' => Order::STATUS_CONFIRMED,
            'admin_note' => 'Livreur en route demain matin',
        ])->assertRedirect();

        $this->assertDatabaseHas('commandes', [
            'id' => $order->id,
            'status' => Order::STATUS_CONFIRMED,
            'handled_by' => $admin->id,
        ]);

        $notif = UserNotification::query()->where('user_id', $client->id)->firstOrFail();
        $this->assertSame('order_confirmed', $notif->type);
        $this->assertStringContainsString('Awa Ndiaye', $notif->message);
        $this->assertStringContainsString('confirmée', $notif->message);
    }

    public function test_repair_appointment_confirmation_sends_exact_local_invitation_notification(): void
    {
        $client = User::factory()->create(['prenom' => 'Moussa', 'nom' => 'Diop']);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($client)->post(route('repairs.store'), [
            'machine_brand' => 'Lenovo ThinkPad',
            'problem_title' => 'Port HDMI endommagé',
            'drop_off_date' => now()->addDay()->toDateString(),
            'problem_description' => 'Aucun signal vidéo vers écran externe.',
        ])->assertRedirect(route('client.dashboard'));

        $repair = RepairAppointment::query()->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.repairs.status', $repair), [
            'status' => RepairAppointment::STATUS_CONFIRMED,
        ])->assertRedirect();

        $notif = UserNotification::query()->where('user_id', $client->id)->firstOrFail();
        $this->assertStringContainsString('Moussa Diop', $notif->message);
        $this->assertStringContainsString('auprès de nos locaux', $notif->message);
        $this->assertStringContainsString('meilleures conditions', $notif->message);
    }

    public function test_warranty_claim_upload_accept_and_reject_notifications(): void
    {
        Storage::fake('public');

        $client = User::factory()->create(['prenom' => 'Ibrahima', 'nom' => 'Fall']);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $invoiceFile = UploadedFile::fake()->createWithContent(
            'facture.png',
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')
        );

        $this->actingAs($client)->post(route('warranties.store'), [
            'machine_brand' => 'Dell Latitude',
            'processor' => 'Intel Core i5',
            'ram' => '16 Go',
            'storage_disk' => 'SSD 512 Go',
            'sale_date' => now()->subMonths(2)->toDateString(),
            'invoice_photo' => $invoiceFile,
        ])->assertRedirect(route('client.dashboard'));

        $claim = WarrantyClaim::query()->firstOrFail();
        $this->assertStringStartsWith('data:image/', $claim->invoice_photo_path);

        // Refus -> message exact du cahier des charges
        $this->actingAs($admin)->patch(route('admin.warranties.status', $claim), [
            'status' => WarrantyClaim::STATUS_REJECTED,
        ])->assertRedirect();

        $rejectNotif = UserNotification::query()->where('user_id', $client->id)->latest('id')->firstOrFail();
        $this->assertStringContainsString('Désolé, mais ces informations ne nous conviennent pas.', $rejectNotif->message);

        // Acceptation -> notification de rendez-vous sur nos locaux
        $this->actingAs($admin)->patch(route('admin.warranties.status', $claim), [
            'status' => WarrantyClaim::STATUS_CONFIRMED,
        ])->assertRedirect();

        $acceptNotif = UserNotification::query()->where('user_id', $client->id)->latest('id')->firstOrFail();
        $this->assertStringContainsString('rendez-vous dans nos locaux', $acceptNotif->message);
    }

    public function test_admin_can_crud_products_and_block_users_and_super_admin_controls_everything(): void
    {
        $client = User::factory()->create(['email' => 'client@test.com']);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'prenom' => 'Paul', 'nom' => 'Admin']);
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'prenom' => 'Boss', 'nom' => 'Super']);

        // Client ne peut accéder ni à admin ni à super-admin
        $this->actingAs($client)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($client)->get(route('super-admin.dashboard'))->assertForbidden();

        // Admin ne peut pas accéder à super-admin
        $this->actingAs($admin)->get(route('super-admin.dashboard'))->assertForbidden();

        // Admin ajoute, modifie, supprime un produit
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Clavier Mécanique Pro',
            'category' => 'Accessoires',
            'brand' => 'Logitech',
            'price' => 45000,
            'stock' => 10,
            'warranty_months' => 12,
            'short_description' => 'Clavier rétroéclairé.',
            'is_active' => 1,
        ])->assertRedirect();

        $product = Product::query()->where('name', 'Clavier Mécanique Pro')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'name' => 'Clavier Mécanique Pro V2',
            'category' => 'Accessoires',
            'brand' => 'Logitech',
            'price' => 48000,
            'stock' => 8,
            'warranty_months' => 12,
            'short_description' => 'Version 2.',
            'is_active' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('produits', ['id' => $product->id, 'name' => 'Clavier Mécanique Pro V2']);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))->assertRedirect();
        $this->assertDatabaseMissing('produits', ['id' => $product->id]);

        // Admin bloque un utilisateur -> connexion refusée
        $this->actingAs($admin)->patch(route('admin.users.toggleBlock', $client))->assertRedirect();
        $this->assertTrue($client->fresh()->is_blocked);

        $this->post('/deconnexion');
        $this->post(route('login.post'), [
            'email' => 'client@test.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Client envoie message et Admin répond -> Super Admin voit réponses admin + messages clients
        $msg = ClientMessage::create([
            'user_id' => $client->id,
            'sender_name' => $client->display_name,
            'sender_email' => $client->email,
            'subject' => 'Question garantie',
            'message' => 'Puis-je passer demain ?',
        ]);

        $this->actingAs($admin)->post(route('admin.messages.reply', $msg), [
            'admin_reply' => 'Oui, nous sommes ouverts de 8h30 à 19h.',
        ])->assertRedirect();

        $superView = $this->actingAs($superAdmin)->get(route('super-admin.dashboard'));
        $superView->assertOk();
        $superView->assertSee('Oui, nous sommes ouverts de 8h30 à 19h.');
        $superView->assertSee('Question garantie');
        $this->assertGreaterThan(0, AdminActivityLog::query()->count());
    }
}
