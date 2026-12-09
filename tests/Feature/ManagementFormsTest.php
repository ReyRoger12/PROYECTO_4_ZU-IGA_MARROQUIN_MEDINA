<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ManagementFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_control_access_to_management_forms(): void
    {
        $customer = User::factory()->create();
        $this->actingAs($customer)->get(route('dashboard'))->assertOk()->assertDontSee('Registrar usuario');
        foreach (['users', 'categories', 'products', 'sales'] as $resource) {
            $this->get(route($resource.'.create'))->assertForbidden();
            $this->post(route($resource.'.store'))->assertForbidden();
        }

        $manager = User::factory()->create(['role' => Role::Manager]);
        $this->actingAs($manager)->get(route('users.create'))->assertForbidden();
        $this->get(route('categories.create'))->assertOk()->assertSee('Guardar categoría');
        $this->get(route('products.index'))->assertOk()->assertSee('Registrar producto');
        $this->get(route('sales.create'))->assertOk()->assertSee('Guardar venta');
    }

    public function test_user_creation_validates_format_uniqueness_flags_and_password_confirmation(): void
    {
        $admin = User::factory()->create(['role' => Role::Administrator]);
        $this->actingAs($admin);
        $form = route('users.create');
        $this->get($form)->assertOk();

        $invalid = $this->from($form)->post(route('users.store'), [
            'name' => ['array'],
            'username' => 'sin espacio',
            'email' => $admin->email,
            'role' => 'inexistente',
            'is_buyer' => 'quizá',
            'is_seller' => '2',
            'password' => 'PruebaLarga123',
            'password_confirmation' => 'Distinta123',
        ])->assertRedirect($form)->assertSessionHasErrors([
            'name', 'username', 'email', 'role', 'is_buyer', 'is_seller',
            'password' => 'Las contraseñas no coinciden.',
        ]);

        $this->visitForm($invalid, $form)->assertOk()->assertSee('Ese correo ya está registrado.')->assertDontSee('PruebaLarga123');

        $data = [
            'name' => 'Comprador',
            'username' => 'COMPRADOR',
            'email' => 'comprador@example.com',
            'role' => Role::Customer->value,
            'is_buyer' => '1',
            'is_seller' => '0',
            'password' => 'PruebaLarga123',
            'password_confirmation' => 'PruebaLarga123',
        ];

        $this->post(route('users.store'), $data)->assertRedirect(route('users.index'))->assertSessionHasNoErrors();
        $buyer = User::where('username', 'comprador')->sole();

        $this->assertTrue($buyer->is_buyer);
        $this->assertFalse($buyer->is_seller);
        $this->assertTrue(Hash::check('PruebaLarga123', $buyer->password));
        $this->get(route('users.edit', $buyer))->assertOk()->assertSee('Deja la contraseña en blanco');

        unset($data['password'], $data['password_confirmation']);
        $oldHash = $buyer->password;
        $this->patch(route('users.update', $buyer), [...$data, 'name' => 'Nuevo nombre'])
            ->assertRedirect(route('users.index'))->assertSessionHasNoErrors();
        $this->assertSame($oldHash, $buyer->refresh()->password);
        $this->assertSame('Nuevo nombre', $buyer->name);

        $this->patch(route('users.update', $admin), [
            ...$data, 'username' => $admin->username, 'email' => $admin->email,
        ])->assertSessionHasErrors(['role' => 'Conserva el rol de administrador en tu propia cuenta.']);
    }

    public function test_catalog_inputs_are_validated_and_product_prices_are_saved_in_cents(): void
    {
        $this->actingAs(User::factory()->create(['role' => Role::Manager]));
        $this->from(route('categories.create'))->post(route('categories.store'), [
            'name' => '--',
            'description' => str_repeat('a', 501),
        ])->assertRedirect(route('categories.create'))->assertSessionHasErrors(['name', 'description']);

        $this->post(route('categories.store'), ['name' => 'Papelería'])->assertRedirect(route('categories.index'));
        $category = Category::sole();
        $this->post(route('categories.store'), ['name' => 'Papelería'])
            ->assertSessionHasErrors(['name' => 'Ya existe una categoría con ese nombre.']);
        $this->patch(route('categories.update', $category), [
            'name' => $category->name, 'description' => 'Cuadernos y lápices',
        ])->assertRedirect(route('categories.index'))->assertSessionHasNoErrors();

        $invalid = $this->from(route('products.create'))->post(route('products.store'), [
            'category_id' => 999,
            'sku' => 'a b',
            'name' => 'A',
            'price' => '10.333',
            'stock' => '-2',
            'is_active' => 'true',
        ])->assertRedirect(route('products.create'))->assertSessionHasErrors([
            'category_id', 'sku', 'name', 'price', 'stock', 'is_active',
        ]);

        $this->visitForm($invalid, route('products.create'))->assertOk()->assertSee('hasta dos decimales');
        $data = [
            'category_id' => $category->id,
            'sku' => 'cuad-01',
            'name' => 'Cuaderno',
            'price' => '19.9',
            'stock' => '4',
            'is_active' => '1',
        ];

        $this->post(route('products.store'), $data)->assertRedirect(route('products.index'))->assertSessionHasNoErrors();
        $product = Product::sole();
        $this->assertSame('CUAD-01', $product->sku);
        $this->assertSame(1990, $product->price_cents);
        $this->get(route('products.index'))->assertOk()->assertSee('19.90');
        $this->get(route('products.edit', $product))->assertOk();

        $product->decrement('stock');
        $this->patch(route('products.update', $product), [...$data, 'original_stock' => '4', 'stock' => '5'])
            ->assertSessionHasErrors('stock');
        $this->patch(route('products.update', $product), [...$data, 'original_stock' => '4', 'name' => 'Cuaderno grande'])
            ->assertRedirect(route('products.index'))->assertSessionHasNoErrors();
        $this->assertSame(3, $product->refresh()->stock);
        $this->assertSame('Cuaderno grande', $product->name);
    }

    public function test_sale_validates_participants_quantity_and_stock_and_uses_the_catalog_price(): void
    {
        $manager = User::factory()->create(['role' => Role::Manager]);
        $buyer = User::factory()->create(['is_buyer' => true, 'is_seller' => true]);
        $seller = User::factory()->create(['is_seller' => true]);
        $product = Product::create([
            'category_id' => Category::create(['name' => 'Papelería'])->id,
            'sku' => 'CUAD-01',
            'name' => 'Cuaderno',
            'price_cents' => 1990,
            'stock' => 5,
            'is_active' => true,
        ]);
        $this->actingAs($manager);
        $form = route('sales.create');
        $this->get($form)->assertOk()->assertSee('disponibles: 5');

        $data = [
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ];

        $this->postJson(route('sales.store'), [...$data, 'seller_id' => (string) $buyer->id])
            ->assertUnprocessable()->assertJsonValidationErrors('seller_id');
        $this->post(route('sales.store'), [...$data, 'buyer_id' => $manager->id, 'quantity' => '1.5'])
            ->assertSessionHasErrors(['buyer_id', 'quantity']);
        $invalid = $this->from($form)->post(route('sales.store'), [...$data, 'quantity' => 6])
            ->assertRedirect($form)->assertSessionHasErrors(['quantity' => 'Solo quedan 5 unidades disponibles.']);
        $this->visitForm($invalid, $form)->assertOk()->assertSee('Solo quedan 5 unidades disponibles.');
        $this->assertDatabaseCount('sales', 0);
        $this->assertSame(5, $product->refresh()->stock);

        $this->post(route('sales.store'), [...$data, 'unit_price_cents' => 1])
            ->assertRedirect(route('sales.index'))->assertSessionHasNoErrors();

        $sale = Sale::sole();
        $this->assertSame(1990, $sale->unit_price_cents);
        $this->assertSame($manager->id, $sale->recorded_by);
        $this->assertSame(3, $product->refresh()->stock);
        $this->assertTrue($buyer->purchases()->sole()->is($sale));
        $this->assertTrue($seller->sales()->sole()->is($sale));
        $this->get(route('sales.index'))->assertOk()->assertSee('39.80');
    }

    private function visitForm(TestResponse $response, string $url): TestResponse
    {
        $cookie = config('session.cookie');

        return $this->withCookie($cookie, $response->getCookie($cookie)->getValue())->get($url);
    }
}
