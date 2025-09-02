<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ticket::create([
            'ticket_no' => 'T1001',
            'driver_name' => 'John Doe',
            'driver_license_no' => 'D1234567',
            'driver_address' => '123 Main St',
            'vehicle_plate_no' => 'ABC123',
            'make' => 'Toyota',
            'color' => 'White',
            'registered_owner' => 'John Doe',
            'registered_address' => '123 Main St',
            'status' => 'unpaid',
            'issued_at' => now()->subDays(3),
        ]);

        Ticket::create([
            'ticket_no' => 'T1002',
            'driver_name' => 'Jane Smith',
            'driver_license_no' => 'S7654321',
            'driver_address' => '456 Oak Ave',
            'vehicle_plate_no' => 'XYZ789',
            'make' => 'Honda',
            'color' => 'Blue',
            'registered_owner' => 'Jane Smith',
            'registered_address' => '456 Oak Ave',
            'status' => 'paid',
            'issued_at' => now()->subDays(10),
        ]);

        Ticket::create([
            'ticket_no' => 'T1003',
            'driver_name' => 'Bob Williams',
            'driver_license_no' => 'W9876543',
            'driver_address' => '789 Pine Rd',
            'vehicle_plate_no' => 'LMN456',
            'make' => 'Ford',
            'color' => 'Black',
            'registered_owner' => 'Bob Williams',
            'registered_address' => '789 Pine Rd',
            'status' => 'unpaid',
            'issued_at' => now()->subDay(),
        ]);
    }
}
