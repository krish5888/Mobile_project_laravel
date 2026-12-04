<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Mobile;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $samsung = Brand::firstOrCreate(['brand_name' => 'Samsung']);
        $apple = Brand::firstOrCreate(['brand_name' => 'Apple']);
        $oneplus = Brand::firstOrCreate(['brand_name' => 'OnePlus']);

        Mobile::firstOrCreate(['mobile_name' => 'Samsung Galaxy A55'], [
            'brand_id' => $samsung->id, 'price' => 38999, 'ram' => '8 GB', 'storage' => '128 GB', 'quantity' => 10
        ]);
        Mobile::firstOrCreate(['mobile_name' => 'Samsung Galaxy S24'], [
            'brand_id' => $samsung->id, 'price' => 74999, 'ram' => '8 GB', 'storage' => '256 GB', 'quantity' => 8
        ]);
        Mobile::firstOrCreate(['mobile_name' => 'iPhone 15'], [
            'brand_id' => $apple->id, 'price' => 69999, 'ram' => '6 GB', 'storage' => '128 GB', 'quantity' => 7
        ]);
        Mobile::firstOrCreate(['mobile_name' => 'iPhone 16'], [
            'brand_id' => $apple->id, 'price' => 79999, 'ram' => '8 GB', 'storage' => '128 GB', 'quantity' => 6
        ]);
        Mobile::firstOrCreate(['mobile_name' => 'OnePlus 12R'], [
            'brand_id' => $oneplus->id, 'price' => 42999, 'ram' => '8 GB', 'storage' => '256 GB', 'quantity' => 9
        ]);
    }
}
