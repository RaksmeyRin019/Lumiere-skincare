<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $addresses = [
            ['email' => 'customer@lumiere.test', 'recipient_name' => 'Dara Customer', 'phone' => '012345678', 'address_line_1' => 'Street 271, Sangkat Boeng Tumpun', 'city' => 'Phnom Penh', 'province' => 'Phnom Penh'],
            ['email' => 'sokha@lumiere.test', 'recipient_name' => 'Sokha Customer', 'phone' => '012345679', 'address_line_1' => 'Street 2004, Sangkat Phnom Penh Thmei', 'city' => 'Phnom Penh', 'province' => 'Phnom Penh'],
            ['email' => 'malis@lumiere.test', 'recipient_name' => 'Malis Customer', 'phone' => '012345680', 'address_line_1' => 'Street 63, BKK1', 'city' => 'Phnom Penh', 'province' => 'Phnom Penh'],
            ['email' => 'rina@lumiere.test', 'recipient_name' => 'Rina Customer', 'phone' => '012345681', 'address_line_1' => 'Street 105, Sangkat Boeng Keng Kang', 'city' => 'Phnom Penh', 'province' => 'Phnom Penh'],
        ];

        foreach ($addresses as $address) {
            $userId = DB::table('users')->where('email', $address['email'])->value('id');

            if (!$userId) {
                continue;
            }

            DB::table('addresses')->updateOrInsert(
                ['user_id' => $userId, 'label' => 'Home'],
                [
                    'recipient_name' => $address['recipient_name'],
                    'phone' => $address['phone'],
                    'address_line_1' => $address['address_line_1'],
                    'address_line_2' => null,
                    'city' => $address['city'],
                    'province' => $address['province'],
                    'postal_code' => null,
                    'country' => 'Cambodia',
                    'is_default' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
