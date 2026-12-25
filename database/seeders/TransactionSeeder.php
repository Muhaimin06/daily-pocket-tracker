<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@dailypocket.test'],
            [
                'name' => 'Demo Pocket User',
                'password' => Hash::make('password123'),
            ]
        );

        $samples = [
            [
                'user_id' => $user->id,
                'title' => 'Uang Saku Mingguan',
                'type' => 'income',
                'category' => 'Uang Saku',
                'amount' => 150000,
                'transaction_date' => now()->subDays(6)->toDateString(),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Es Kopi Susu',
                'type' => 'expense',
                'category' => 'Makanan & Minuman',
                'amount' => 18000,
                'transaction_date' => now()->subDays(5)->toDateString(),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Pulpen & Buku Catatan',
                'type' => 'expense',
                'category' => 'Kebutuhan Pribadi & Perlengkapan',
                'amount' => 27000,
                'transaction_date' => now()->subDays(4)->toDateString(),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Ongkos Perjalanan Harian',
                'type' => 'expense',
                'category' => 'Transportasi',
                'amount' => 14000,
                'transaction_date' => now()->subDays(3)->toDateString(),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Nongkrong Sore',
                'type' => 'expense',
                'category' => 'Hiburan / Nongkrong',
                'amount' => 25000,
                'transaction_date' => now()->subDays(2)->toDateString(),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Sabun Cuci Muka & Tisu',
                'type' => 'expense',
                'category' => 'Kebutuhan Pribadi & Perlengkapan',
                'amount' => 32000,
                'transaction_date' => now()->subDay()->toDateString(),
            ],
            [
                'user_id' => $user->id,
                'title' => 'Makan Siang',
                'type' => 'expense',
                'category' => 'Makanan & Minuman',
                'amount' => 22000,
                'transaction_date' => now()->toDateString(),
            ],
        ];

        foreach ($samples as $sample) {
            Transaction::firstOrCreate(
                [
                    'user_id' => $sample['user_id'],
                    'title' => $sample['title'],
                    'transaction_date' => $sample['transaction_date'],
                ],
                $sample
            );
        }
    }
}