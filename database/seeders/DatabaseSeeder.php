<?php

namespace Database\Seeders;

use App\Models\Ruangan;
use App\Models\TipeRuangan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tipe = [
            ['Duo Booth', '2 orang', 'PS4 Pro', 'TV 4K 50 inci',
                'Bean bag, area bermain standar', 11000, ['DB-01']],
            ['Co-op Room', '3–4 orang', 'PS4 Pro', 'TV 4K 50 inci',
                'Ruang privat, sofa premium, AC bersama, Netflix', 18000, ['CO-01']],
            ['Co-op Plus', '3–4 orang', 'PS4 Pro', 'TV 4K 55 inci',
                'Ruang privat lebih luas, sofa bed premium, AC bersama, Netflix', 23000, ['CP-01']],
            ['Squad Room', '5–6 orang', 'PS4 Pro + Nintendo Switch', 'TV 4K 55 inci',
                'Ruang privat, sofa bed premium, AC khusus ruangan, Netflix', 28000, ['SQ-01', 'SQ-02']],
            ['Next-Gen Lounge', '5–6 orang', 'PS5 + Nintendo Switch', 'TV 8K 65 inci',
                'Ruang privat, sofa bed premium, AC khusus ruangan, Netflix dan Disney+ Hotstar', 38000, ['NG-01']],
            ['Cinema Lounge', '6–7 orang', 'PS5 + Nintendo Switch', 'TV 8K 75 inci',
                'Sleeper sofa premium, AC khusus ruangan, Netflix dan Disney+ Hotstar, Dolby Atmos', 53000, ['CL-01']],
            ['Boss Level VR', '7–8 orang', 'PS5 + Nintendo Switch + PS VR2', 'TV 8K 75 inci',
                'Ruang privat, sleeper sofa premium, AC khusus ruangan, Netflix dan Disney+ Hotstar, Dolby Atmos', 67000, ['VR-01']],
        ];

        DB::transaction(function () use ($tipe): void {
            foreach ($tipe as [$nama, $kapasitas, $konsol, $tv, $fasilitas, $harga, $kodeRuangan]) {
                $paket = TipeRuangan::firstOrCreate(['nama' => $nama], [
                    'kapasitas' => $kapasitas,
                    'konsol' => $konsol,
                    'tv' => $tv,
                    'fasilitas' => $fasilitas,
                    'harga_per_jam' => $harga,
                ]);

                foreach ($kodeRuangan as $kode) {
                    Ruangan::firstOrCreate(['kode' => $kode], [
                        'tipe_ruangan_id' => $paket->id,
                        'aktif' => true,
                    ]);
                }
            }

            if (app()->environment(['local', 'testing'])) {
                $this->buatAkunDemo('Admin Demo', 'admin@rental.test', 'admin');
                $this->buatAkunDemo('Pelanggan Demo', 'pelanggan@rental.test', 'pelanggan');
            }
        });
    }

    private function buatAkunDemo(string $nama, string $email, string $role): void
    {
        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) {
            $user->forceFill(['name' => $nama, 'role' => $role, 'password' => 'DemoPS123!'])->save();
        }
    }
}
