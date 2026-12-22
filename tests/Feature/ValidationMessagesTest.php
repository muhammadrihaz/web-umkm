<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ValidationMessagesTest extends TestCase
{
    use RefreshDatabase;

    /** @param array<string, mixed> $payload
     * @param  array<string, string>  $errors
     */
    #[DataProvider('invalidForms')]
    public function test_forms_explain_invalid_input_in_indonesian(string $route, string $method, string $role, array $payload, array $errors): void
    {
        if ($role === 'admin') {
            $this->actingAs(User::factory()->admin()->create());
        } elseif ($role === 'customer') {
            $this->actingAs(User::factory()->create());
        }

        $this->{$method}(route($route), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors($errors);
    }

    /** @return array<string, array{string, string, string, array<string, mixed>, array<string, string>}> */
    public static function invalidForms(): array
    {
        return [
            'login required fields' => ['login.store', 'post', 'guest', [], [
                'email' => 'Email wajib diisi.', 'password' => 'Kata sandi wajib diisi.',
            ]],
            'forgot password email' => ['password.email', 'post', 'guest', ['email' => 'bukan-email'], [
                'email' => 'Email harus berupa alamat email yang benar, misalnya nama@contoh.com.',
            ]],
            'reset password length and link' => ['password.update', 'post', 'guest', ['password' => 'abc', 'password_confirmation' => 'abc'], [
                'password' => 'Kata sandi minimal 8 karakter.',
                'token' => 'Tautan pengaturan ulang kata sandi tidak lengkap. Silakan minta tautan baru.',
            ]],
            'profile name length' => ['profile.update', 'put', 'customer', ['name' => str_repeat('a', 256)], [
                'name' => 'Nama maksimal 255 karakter.',
            ]],
            'address required fields' => ['profile.addresses.store', 'post', 'customer', [], [
                'label' => 'Label alamat wajib diisi.', 'recipient_name' => 'Nama penerima wajib diisi.',
                'phone' => 'Nomor telepon wajib diisi.', 'address_line' => 'Alamat lengkap wajib diisi.',
            ]],
            'cart quantity range' => ['cart.store', 'post', 'customer', ['quantity' => 0], [
                'quantity' => 'Jumlah produk minimal 1.',
            ]],
            'checkout delivery requirements' => ['checkout.store', 'post', 'customer', ['fulfillment_method' => 'delivery'], [
                'delivery_zone_id' => 'Pilih zona pengiriman untuk pesanan yang dikirim ke alamat.',
                'delivery_address' => 'Alamat pengiriman wajib diisi untuk pesanan yang dikirim ke alamat.',
                'idempotency_key' => 'Data checkout belum lengkap. Muat ulang halaman checkout dan coba lagi.',
            ]],
            'checkout unavailable choices' => ['checkout.store', 'post', 'customer', ['fulfillment_method' => 'lainnya', 'payment_method' => 'lainnya'], [
                'fulfillment_method' => 'Pilihan Cara menerima pesanan tidak tersedia. Silakan pilih kembali.',
                'payment_method' => 'Pilihan Metode pembayaran tidak tersedia. Silakan pilih kembali.',
            ]],
            'product price and category' => ['admin.products.store', 'post', 'admin', ['price' => 'abc', 'category_id' => 999], [
                'price' => 'Harga harus berupa angka bulat, tanpa koma atau titik.',
                'category_id' => 'Kategori yang dipilih tidak ditemukan. Silakan pilih kembali.',
            ]],
            'category required name' => ['admin.categories.store', 'post', 'admin', [], [
                'name' => 'Nama wajib diisi.',
            ]],
            'delivery fee minimum' => ['admin.delivery-zones.store', 'post', 'admin', ['fee' => -1], [
                'fee' => 'Ongkos kirim minimal 0.',
            ]],
            'business whatsapp format' => ['admin.settings.update', 'put', 'admin', ['business_whatsapp' => 'abc'], [
                'business_whatsapp' => 'Nomor WhatsApp hanya boleh berisi angka, spasi, tanda +, tanda hubung (-), dan tanda kurung. Contoh: +628123456789.',
            ]],
        ];
    }

    public function test_stock_errors_explain_quantity_and_reason(): void
    {
        $product = Product::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        $this->put(route('admin.inventory.update', $product), ['stock_on_hand' => -1, 'reason' => 'a'])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'stock_on_hand' => 'Jumlah stok minimal 0.',
                'reason' => 'Alasan minimal 5 karakter.',
            ]);

        $this->assertSame($product->stock_on_hand, $product->fresh()->stock_on_hand);
    }

    public function test_archived_product_sku_explains_how_to_reuse_the_product(): void
    {
        $product = Product::factory()->create();
        $product->delete();
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.products.store'), ['sku' => $product->sku])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'sku' => 'Kode produk (SKU) sudah digunakan, termasuk oleh produk arsip. Gunakan kode lain atau pulihkan produk yang sudah ada.',
            ]);

        $this->assertSoftDeleted($product);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_expired_reset_link_explains_how_to_request_a_new_link(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.update'), [
            'email' => $user->email, 'token' => 'expired-token',
            'password' => 'Password123', 'password_confirmation' => 'Password123',
        ])->assertRedirect()->assertSessionHasErrors([
            'email' => 'Tautan pengaturan ulang kata sandi sudah kedaluwarsa atau tidak sesuai. Silakan minta tautan baru.',
        ]);

        $this->assertSame($user->password, $user->fresh()->password);
    }
}
