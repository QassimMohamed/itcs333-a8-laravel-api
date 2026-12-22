<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    // Seed at least 5 items (used by the autograder).
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook',   'price' => 3.50,  'stock' => 40],
            ['name' => 'Pen',        'price' => 1.25,  'stock' => 120],
            ['name' => 'Backpack',   'price' => 18.00, 'stock' => 12],
            ['name' => 'Calculator', 'price' => 9.75,  'stock' => 25],
            ['name' => 'Stapler',    'price' => 4.20,  'stock' => 30],
            ['name' => 'USB Drive',  'price' => 6.99,  'stock' => 50],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
