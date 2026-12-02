<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Vacation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vacations = Vacation::pluck('id', 'code');
        $fallbackId = Vacation::firstOrFail()->id;

        $codes = ['PAKET-001', 'PAKET-002', 'PAKET-003', 'PAKET-004', 'PAKET-005'];
        $vacationIds = [];

        foreach($codes as $code) {
            $vacationIds[$code] = $vacations[$code] ?? $fallbackId;
        }

        $users = User::pluck('id', 'full_name');
        $fallbackId = Vacation::firstOrFail()->id;

        $names = ['Administrator', 'Kasir 1'];
        $nameIds = [];

        foreach($names as $name) {
            $nameIds[$name] = $users[$name] ?? $fallbackId;
        }

        $reservations = [
            [
                'code' => 'RSV-001',
                'vacation_id' => $vacationIds['PAKET-001'],
                'user_id' => $nameIds['Administrator'],
                'name' => 'Ahmad',
                'no_hp' => '082293771866',
                'kunjungan' => now()->subDays(2)->toDateString(),
                'jumlah_peserta' => '5',
                'total_bayar' => '25000',
                'status' => 'Lunas',
            ],
            [
                'code' => 'RSV-002',
                'vacation_id' => $vacationIds['PAKET-002'],
                'user_id' => $nameIds['Kasir 1'],
                'name' => 'Ningsih',
                'no_hp' => '089288198820',
                'kunjungan' => now()->subMonth(2)->toDateString(),
                'jumlah_peserta' => '8',
                'total_bayar' => '16000',
                'status' => 'Booking',
            ],
            [
                'code' => 'RSV-003',
                'vacation_id' => $vacationIds['PAKET-003'],
                'user_id' => $nameIds['Administrator'],
                'name' => 'Hendra',
                'no_hp' => '081919928930',
                'kunjungan' => now()->subMonth(1)->toDateString(),
                'jumlah_peserta' => '10',
                'total_bayar' => '150000',
                'status' => 'Batal',
            ],
        ];

        foreach($reservations as $reservation) {
            Reservation::updateOrCreate([
                'code' => $reservation['code'],
                'vacation_id' => $reservation['vacation_id'],
                'user_id' => $reservation['user_id'],
                'name' => $reservation['name'],
                'no_hp' => $reservation['no_hp'],
                'kunjungan' => $reservation['kunjungan'],
                'jumlah_peserta' => $reservation['jumlah_peserta'],
                'total_bayar' => $reservation['total_bayar'],
                'status' => $reservation['status'],
            ]);
        };
    }
}
