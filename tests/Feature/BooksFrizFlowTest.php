<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Book;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BooksFrizFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeCustomer(array $overrides = []): User
    {
        return User::create(array_merge([
            'name'       => 'Pelanggan Uji',
            'email'      => 'customer@booksfriz.test',
            'password'   => 'Password@123',
            'phone'      => '081234567890',
            'address'    => 'Jl. Merdeka No. 1, Jakarta',
            'role'       => 'user',
            'created_at' => now(),
        ], $overrides));
    }

    private function makeAdmin(array $overrides = []): User
    {
        return User::create(array_merge([
            'name'       => 'Admin Uji',
            'email'      => 'admin@booksfriz.test',
            'password'   => 'Admin@12345',
            'role'       => 'admin',
            'created_at' => now(),
        ], $overrides));
    }

    public function test_public_pages_and_catalog_filters_work(): void
    {
        $cat = Category::create([
            'name'        => 'Pemrograman',
            'description' => 'Buku teknologi',
            'created_at'  => now(),
        ]);

        $book = Book::create([
            'category_id' => $cat->id,
            'title'       => 'Clean Code',
            'author'      => 'Robert C. Martin',
            'publisher'   => 'Prentice Hall',
            'year'        => 2008,
            'price'       => 150000,
            'stock'       => 5,
            'description' => 'Panduan menulis kode bersih.',
            'created_at'  => now(),
        ]);

        Banner::create([
            'title'      => 'Promo BooksFriz',
            'subtitle'   => 'Diskon spesial koleksi literasi',
            'badge_text' => 'Pilihan Editor',
            'btn1_label' => 'Lihat Katalog',
            'btn1_url'   => '#katalog',
            'is_active'  => true,
            'sort_order' => 1,
            'created_at' => now(),
        ]);

        $this->get('/')->assertOk()->assertSee('Clean Code')->assertSee('Promo BooksFriz');
        $this->get('/?q=Clean&category=' . $cat->id . '&sort=price_low')->assertOk()->assertSee('Clean Code');
        $this->get('/books/' . $book->id)->assertOk()->assertSee('Robert C. Martin');
        $this->get('/about')->assertOk()->assertSee('BooksFriz');
    }

    public function test_customer_register_cart_checkout_order_and_contact_flow(): void
    {
        $cat = Category::create(['name' => 'Fiksi', 'created_at' => now()]);
        $book = Book::create([
            'category_id' => $cat->id,
            'title'       => 'Laskar Pelangi',
            'author'      => 'Andrea Hirata',
            'publisher'   => 'Bentang Pustaka',
            'year'        => 2005,
            'price'       => 85000,
            'stock'       => 4,
            'created_at'  => now(),
        ]);

        // Guest quick-add returns requireLogin JSON
        $this->postJson('/cart/quick-add', ['book_id' => $book->id, 'format' => 'json'])
            ->assertOk()
            ->assertJson(['success' => false, 'requireLogin' => true]);

        // Register new user
        $this->post('/register', [
            'name'                  => 'Budi Pembaca',
            'email'                 => 'budi@booksfriz.test',
            'phone'                 => '08123456789',
            'password'              => 'Budi@2026',
            'password_confirmation' => 'Budi@2026',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticated();
        $user = User::where('email', 'budi@booksfriz.test')->firstOrFail();

        // Add to cart & update qty
        $this->postJson('/cart/quick-add', ['book_id' => $book->id, 'format' => 'json'])
            ->assertOk()
            ->assertJson(['success' => true, 'cartCount' => 1]);

        $this->postJson('/cart/update', ['book_id' => $book->id, 'qty' => 2, 'format' => 'json'])
            ->assertOk()
            ->assertJson(['success' => true, 'qty' => 2, 'cartCount' => 2]);

        // Exceed stock gets capped
        $this->postJson('/cart/update', ['book_id' => $book->id, 'qty' => 99, 'format' => 'json'])
            ->assertOk()
            ->assertJson(['success' => true, 'warning' => true, 'qty' => 4]);

        // Set qty back to 2 before checkout
        $this->postJson('/cart/update', ['book_id' => $book->id, 'qty' => 2, 'format' => 'json'])
            ->assertOk();

        // Checkout page
        $this->post('/checkout', ['selected_items' => [$book->id]])
            ->assertOk()
            ->assertSee('Laskar Pelangi');

        // Checkout without payment_proof fails validation
        $this->post('/checkout/process', [
            'recipient_name'   => 'Budi Pembaca',
            'recipient_phone'  => '08123456789',
            'shipping_address' => 'Jl. Sudirman No. 10, Jakarta',
            'payment_channel'  => 'Transfer Bank BCA',
        ])->assertSessionHasErrors('payment_proof');

        // Checkout with non-image file fails validation
        $this->post('/checkout/process', [
            'recipient_name'   => 'Budi Pembaca',
            'recipient_phone'  => '08123456789',
            'shipping_address' => 'Jl. Sudirman No. 10, Jakarta',
            'payment_channel'  => 'Transfer Bank BCA',
            'payment_proof'    => UploadedFile::fake()->create('bukan_gambar.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('payment_proof');

        // Checkout process with valid payment_proof image
        $response = $this->post('/checkout/process', [
            'recipient_name'   => 'Budi Pembaca',
            'recipient_phone'  => '08123456789',
            'shipping_address' => 'Jl. Sudirman No. 10, Jakarta',
            'payment_channel'  => 'Transfer Bank BCA',
            'payment_proof'    => UploadedFile::fake()->image('bukti_transfer.jpg', 600, 800),
            'notes'            => 'Titip di lobi',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertNull(session('danger'), (string) session('danger'));
        $order = Order::where('user_id', $user->id)->firstOrFail();
        $response->assertRedirect(route('orders.success', $order->id));

        $this->assertStringStartsWith('BFR-', $order->order_number);
        $this->assertNotNull($order->payment_proof);
        $this->assertFileExists(public_path('uploads/payment_proofs/' . $order->payment_proof));
        $this->assertEquals(170000, $order->total_amount);
        $this->assertEquals('Sudah Dibayar (Menunggu Verifikasi)', $order->payment_status);
        $this->assertEquals('Menunggu Konfirmasi', $order->order_status);
        $this->assertEquals(2, $book->fresh()->stock);

        Order::deletePaymentProofFile($order->payment_proof);

        $item = $order->items()->firstOrFail();
        $this->assertEquals('Laskar Pelangi', $item->book_title);
        $this->assertEquals(170000, $item->subtotal);

        $this->get(route('orders.index'))->assertOk()->assertSee($order->order_number);
        $this->get(route('orders.show', $order->id))->assertOk()->assertSee('Laskar Pelangi');
        $this->get(route('orders.success', $order->id))->assertOk()->assertSee($order->order_number);

        // Another user cannot view this order
        $otherUser = $this->makeCustomer(['email' => 'other@booksfriz.test']);
        $this->actingAs($otherUser)->get(route('orders.show', $order->id))->assertNotFound();

        // Contact submit & Admin reply flow
        $this->actingAs($user)->post(route('contact.store'), [
            'topic'        => 'Status Pengiriman & Cek Resi',
            'order_number' => $order->order_number,
            'subject'      => 'Cek Resi',
            'message'      => 'Mohon info resi pengiriman.',
        ])->assertRedirect(route('contact', ['tab' => 'my_messages']));

        $msg = ContactMessage::where('user_id', $user->id)->firstOrFail();
        $this->assertStringStartsWith('PSN-', $msg->ticket_number);
        $this->assertEquals('Menunggu Tanggapan', $msg->status);

        // Cart page & Profile update
        $this->actingAs($user)->get(route('cart.index'))->assertOk();
        $this->actingAs($user)->get(route('profile.edit'))->assertOk();
        $this->actingAs($user)->put(route('profile.update'), [
            'name'    => 'Budi Updated',
            'email'   => 'budi@booksfriz.test',
            'phone'   => '08123456789',
            'address' => 'Jl. Thamrin No. 2',
        ])->assertSessionHas('success');
        $this->assertEquals('Budi Updated', $user->fresh()->name);
    }

    public function test_admin_guards_crud_and_order_stock_restoration(): void
    {
        $customer = $this->makeCustomer();
        $admin = $this->makeAdmin();

        // Guest and customer get 403 on admin routes
        $this->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/admin')->assertStatus(403);

        // Admin cannot access customer cart
        $this->actingAs($admin)->postJson('/cart/quick-add', ['book_id' => 1, 'format' => 'json'])
            ->assertOk()
            ->assertJson(['success' => false]);

        $this->actingAs($admin)->get('/admin')->assertOk();

        // Category CRUD + duplicate prevention
        $this->actingAs($admin)->post('/admin/categories', [
            'name'        => 'Bisnis',
            'description' => 'Ekonomi dan bisnis',
        ])->assertRedirect(route('admin.categories.index'));

        $this->actingAs($admin)->post('/admin/categories', [
            'name' => ' bisnis ',
        ])->assertSessionHasErrors('name');

        $cat = Category::where('name', 'Bisnis')->firstOrFail();

        // Book CRUD
        $this->actingAs($admin)->post('/admin/books', [
            'category_id' => $cat->id,
            'title'       => 'Atomic Habits',
            'author'      => 'James Clear',
            'publisher'   => 'Gramedia',
            'year'        => 2019,
            'price'       => 120000,
            'stock'       => 3,
        ])->assertRedirect(route('admin.books.index'));

        $book = Book::where('title', 'Atomic Habits')->firstOrFail();

        // Cannot delete book while stock > 0
        $this->actingAs($admin)->delete("/admin/books/{$book->id}")
            ->assertSessionHas('danger');
        $this->assertDatabaseHas('books', ['id' => $book->id]);

        // Customer places order, admin verifies/rejects/reuploads/approves/cancels
        $this->actingAs($customer)->postJson('/cart/quick-add', ['book_id' => $book->id, 'format' => 'json'])->assertOk();
        $this->actingAs($customer)->post('/checkout/process', [
            'recipient_name'   => 'Pelanggan Uji',
            'recipient_phone'  => '081234567890',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'payment_channel'  => 'QRIS Instant',
            'payment_proof'    => UploadedFile::fake()->image('bukti_awal.png', 500, 500),
        ]);
        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $firstProof = $order->payment_proof;
        $this->assertEquals(2, $book->fresh()->stock);

        // Admin cannot ship before payment is Lunas
        $this->actingAs($admin)->post("/admin/orders/{$order->id}/status", [
            'payment_status' => 'Sudah Dibayar (Menunggu Verifikasi)',
            'order_status'   => 'Sedang Dikirim',
        ])->assertSessionHas('warning');
        $this->assertEquals('Menunggu Konfirmasi', $order->fresh()->order_status);

        // Admin rejects blurry payment proof
        $this->actingAs($admin)->post(route('admin.orders.rejectPayment', $order->id), [
            'payment_rejection_reason' => 'Foto buram, nominal tidak terbaca.',
        ])->assertSessionHas('info');
        $this->assertEquals('Menunggu Pembayaran', $order->fresh()->payment_status);
        $this->assertEquals('Foto buram, nominal tidak terbaca.', $order->fresh()->payment_rejection_reason);

        // Customer re-uploads clear payment proof
        $this->actingAs($customer)->post(route('orders.uploadProof', $order->id), [
            'payment_proof' => UploadedFile::fake()->image('bukti_jelas.jpg', 700, 700),
        ])->assertSessionHas('success');
        $secondProof = $order->fresh()->payment_proof;
        $this->assertNotEquals($firstProof, $secondProof);
        $this->assertEquals('Sudah Dibayar (Menunggu Verifikasi)', $order->fresh()->payment_status);
        $this->assertNull($order->fresh()->payment_rejection_reason);

        // Admin approves payment proof
        $this->actingAs($admin)->post(route('admin.orders.approvePayment', $order->id))
            ->assertSessionHas('success');
        $this->assertEquals('Lunas', $order->fresh()->payment_status);
        $this->assertEquals('Sedang Diproses', $order->fresh()->order_status);
        $this->assertNotNull($order->fresh()->payment_verified_at);

        Order::deletePaymentProofFile($secondProof);

        $this->actingAs($admin)->post("/admin/orders/{$order->id}/status", [
            'payment_status' => 'Dibatalkan',
            'order_status'   => 'Dibatalkan',
        ])->assertSessionHas('success');

        $this->assertEquals('Dibatalkan', $order->fresh()->order_status);
        $this->assertEquals('Dibatalkan', $order->fresh()->payment_status);
        $this->assertEquals(3, $book->fresh()->stock);

        // Set stock 0 and delete book (should succeed because order is cancelled)
        $book->update(['stock' => 0]);
        $this->actingAs($admin)->delete("/admin/books/{$book->id}")
            ->assertRedirect(route('admin.books.index'));
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
        $this->assertNull($order->items()->first()->book_id);
        $this->assertEquals('Atomic Habits', $order->items()->first()->book_title);

        // Admin orders, users, messages views & reply
        $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders.show', $order->id))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();

        $msg = ContactMessage::create([
            'ticket_number' => 'PSN-20261201-ABCD',
            'user_id'       => $customer->id,
            'topic'         => 'Lainnya',
            'name'          => $customer->name,
            'email'         => $customer->email,
            'subject'       => 'Pertanyaan Umum',
            'message'       => 'Apakah buka hari Minggu?',
            'status'        => 'Menunggu Tanggapan',
            'created_at'    => now(),
        ]);

        $this->actingAs($admin)->get(route('admin.messages.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.messages.show', $msg->id))->assertOk();
        $this->actingAs($admin)->post(route('admin.messages.reply', $msg->id), [
            'reply' => 'Kami buka Senin sampai Sabtu.',
        ])->assertSessionHas('success');

        $this->assertEquals('Sudah Dibalas', $msg->fresh()->status);
    }
}
