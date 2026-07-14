<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;

class WalletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //creating wallets for the sample users
        $users = User::all();

        foreach ($users as $user) {
            Wallet::updateOrCreate(
                ['user_id' => $user->id],
                ['balance' => 1000] //initial balance set as 1000 for starting testing right away
            );
        }
    }
}
