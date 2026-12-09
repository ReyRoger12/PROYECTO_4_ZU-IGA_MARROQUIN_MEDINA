<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_is_disabled_by_default(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('sales', 0);
    }

    public function test_demo_data_is_created_once_and_existing_stock_is_preserved(): void
    {
        $password = 'Demo1-'.Str::random(20);
        config([
            'demo.seed' => true,
            'demo.email' => 'gerente@example.test',
            'demo.password' => $password,
        ]);

        $this->seed(DatabaseSeeder::class);

        $manager = User::where('username', 'demo-mercado')->sole();
        $this->assertSame(Role::Manager, $manager->role);
        $this->assertSame('gerente@example.test', $manager->email);
        $this->assertTrue(Hash::check($password, $manager->password));
        $this->assertDatabaseHas('users', ['username' => 'demo-comprador', 'is_buyer' => true]);
        $this->assertDatabaseHas('users', ['username' => 'demo-vendedor', 'is_seller' => true]);
        $this->assertDatabaseHas('products', ['sku' => 'DEMO-LIBRETA', 'stock' => 28]);
        $this->assertDatabaseHas('sales', ['recorded_by' => $manager->id, 'quantity' => 2]);

        Product::where('sku', 'DEMO-LIBRETA')->update(['stock' => 10]);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 3);
        $this->assertDatabaseCount('categories', 4);
        $this->assertDatabaseCount('products', 6);
        $this->assertDatabaseCount('sales', 2);
        $this->assertDatabaseHas('products', ['sku' => 'DEMO-LIBRETA', 'stock' => 10]);
    }

    public function test_demo_seed_does_not_replace_an_existing_profile(): void
    {
        User::factory()->create(['username' => 'demo-mercado', 'email' => 'existente@example.test']);
        config([
            'demo.seed' => true,
            'demo.email' => 'gerente@example.test',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Ya existe un perfil distinto con el usuario demo-mercado.');

        $this->seed(DemoSeeder::class);
    }
}
