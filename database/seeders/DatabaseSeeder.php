<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        Transaction::create([
            'transaction_id' => 'TRX123456',
            'merchant_order_id' => 'ORDER-10001',
            'customer_name' => 'John Doe',
            'customer_email' => 'john.doe@example.com',
            'amount' => 150000,
            'currency' => 'IDR',
            'callback_url' => 'https://merchant.test/callback',
            'return_url' => 'https://merchant.test/return',
        ]);
    }
}
