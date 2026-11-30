<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;


class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        /*
        $table->id();
            
            $table->foreignId('user_id')->constrained();
            $table->foreignId('product_id')->constrained();

            $table->integer('quantity');
             $table->integer('total');
            $table->timestamps();
        */
        DB::table('Orders')->insert([
            [
                'product_id' => 4,
                'user_id' => 1,
                'quantity' => 2,
                'total' => 44000,
                'created_at' => now(),
            ],
        ]);
    }
}
