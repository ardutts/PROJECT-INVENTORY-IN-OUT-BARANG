<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name'=>'Kopi Arabica','price'=>20000,'stock'=>50,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Teh Hijau','price'=>15000,'stock'=>30,'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Roti Bakar','price'=>12000,'stock'=>20,'created_at'=>now(),'updated_at'=>now()]
        ];

        foreach ($products as $product) {
            $exists = DB::table('products')->where('name', $product['name'])->first();
            if (!$exists) {
                DB::table('products')->insert($product);
            }
        }
    }
}
