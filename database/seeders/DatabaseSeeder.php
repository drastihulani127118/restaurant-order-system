<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Sample data for the demo
    public function run(): void
    {
        $samples = [
            ['Table 4', 'served', [['Paneer Tikka', 1, 220], ['Butter Naan', 3, 45]]],
            ['Rahul (Takeaway)', 'preparing', [['Veg Biryani', 2, 180], ['Masala Chaas', 2, 40]]],
            ['Table 2', 'placed', [['Masala Dosa', 2, 120], ['Cold Coffee', 2, 90]]],
        ];

        foreach ($samples as $i => [$customer, $status, $items]) {
            $order = Order::firstOrNew(['order_number' => 'ORD-DEMO-' . ($i + 1)]);
            if ($order->exists) {
                continue;
            }
            $order->fill([
                'customer_ref' => $customer,
                'ordered_at'   => now()->subHours(3 - $i),
                'status'       => $status,
                'total_amount' => collect($items)->sum(fn ($x) => $x[1] * $x[2]),
            ])->save();

            foreach ($items as [$name, $qty, $price]) {
                $order->items()->create(['item_name' => $name, 'quantity' => $qty, 'price' => $price]);
            }
        }
    }
}
