<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! config('demo.seed')) {
            return;
        }

        DB::transaction(function (): void {
            $email = strtolower(trim((string) config('demo.email')));
            $existing = User::where('username', 'demo-mercado')->first();

            if ($existing !== null) {
                if ($existing->email !== $email || $existing->role !== Role::Manager) {
                    throw new RuntimeException('Ya existe un perfil distinto con el usuario demo-mercado.');
                }

                return;
            }

            $credentials = Validator::make([
                'email' => $email,
                'password' => config('demo.password'),
            ], [
                'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email'],
                'password' => ['required', 'string', Password::min(12)->letters()->numbers(), 'regex:/\A[^\x00]{12,72}\z/s'],
            ], [], [
                'email' => 'DEMO_USER_EMAIL',
                'password' => 'DEMO_USER_PASSWORD',
            ])->validate();

            $manager = User::create([
                ...$credentials,
                'username' => 'demo-mercado',
                'name' => 'Gerente de demostración',
                'role' => Role::Manager,
            ]);

            $buyer = $this->participant('demo-comprador', 'Comprador de demostración', true);
            $seller = $this->participant('demo-vendedor', 'Vendedor de demostración', false);

            $catalog = [
                'Papelería (demo)' => [
                    ['DEMO-LIBRETA', 'Libreta cuadriculada', 6500, 30],
                    ['DEMO-BOLIGRAFOS', 'Paquete de bolígrafos', 8900, 24],
                ],
                'Accesorios (demo)' => [
                    ['DEMO-TECLADO', 'Teclado USB', 34900, 12],
                    ['DEMO-RATON', 'Ratón inalámbrico', 22900, 18],
                ],
                'Organización (demo)' => [
                    ['DEMO-CARPETA', 'Carpeta tamaño carta', 4200, 32],
                    ['DEMO-ORGANIZADOR', 'Organizador de escritorio', 15900, 10],
                ],
            ];

            $products = [];
            foreach ($catalog as $categoryName => $items) {
                $category = Category::create(['name' => $categoryName]);

                foreach ($items as [$sku, $name, $price, $stock]) {
                    $products[$sku] = Product::create([
                        'category_id' => $category->id,
                        'sku' => $sku,
                        'name' => $name,
                        'price_cents' => $price,
                        'stock' => $stock,
                        'is_active' => true,
                    ]);
                }
            }

            foreach (['DEMO-LIBRETA' => 2, 'DEMO-TECLADO' => 1] as $sku => $quantity) {
                $product = $products[$sku];
                $product->decrement('stock', $quantity);

                Sale::create([
                    'product_id' => $product->id,
                    'buyer_id' => $buyer->id,
                    'seller_id' => $seller->id,
                    'recorded_by' => $manager->id,
                    'quantity' => $quantity,
                    'unit_price_cents' => $product->price_cents,
                ]);
            }
        });
    }

    private function participant(string $username, string $name, bool $buyer): User
    {
        return User::create([
            'username' => $username,
            'name' => $name,
            'email' => $username.'@example.test',
            'password' => Str::random(40),
            'is_buyer' => $buyer,
            'is_seller' => ! $buyer,
        ]);
    }
}
