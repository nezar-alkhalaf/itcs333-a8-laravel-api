<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.5, 'stock' => 50],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 200],
            ['name' => 'Backpack', 'price' => 25, 'stock' => 15],
            ['name' => 'Ruler', 'price' => 0.75, 'stock' => 80],
            ['name' => 'Calculator', 'price' => 12, 'stock' => 20],
            ['name' => 'Highlighter', 'price' => 1.5, 'stock' => 60],
        ];

        foreach ($items as $i) {
            Item::create($i);
        }
    }
}
