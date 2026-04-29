<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $vegetables = [
            'Selada Keriting Hijau (per kg)', 
            'Selada Romaine (per kg)', 
            'Selada Butterhead (per kg)', 
            'Kangkung Hidroponik (per ikat)', 
            'Bayam Hijau (per ikat)', 
            'Bayam Merah (per ikat)', 
            'Pakcoy Hidroponik (per kg)', 
            'Sawi Pagoda (per kg)', 
            'Tomat Cherry Hidroponik (250gr)', 
            'Kale Curly (per kg)', 
            'Mint Leaves (per 100gr)', 
            'Basil Leaves (per 100gr)'
        ];

        return [
            'name' => fake()->randomElement($vegetables),
            'price' => fake()->numberBetween(5000, 45000),
            'stock' => fake()->numberBetween(10, 50),
            'description' => 'Sayuran segar hasil panen hidroponik sekolah HydroAssist.',
        ];
    }
}
