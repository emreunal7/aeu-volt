<?php

namespace Database\Seeders;

use App\Models\SarjIslemi;
use App\Models\Surucu;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $emre = Surucu::create([
            'ad_soyad' => 'Ali Emre Ünal',
            'plaka' => '34 PJ 2899',
            'arac_modeli' => 'Tesla Model Y Long Range',
            'bakiye' => 1100.00,
            'bildirim_tercihi' => 'arac_ekrani',
        ]);

        $mert = Surucu::create([
            'ad_soyad' => 'Mert Deniz Kopuz',
            'plaka' => '34 SKD 412',
            'arac_modeli' => 'Škoda Enyaq Coupé RS',
            'bakiye' => 750.00,
            'bildirim_tercihi' => 'mobil',
        ]);

        Surucu::create([
            'ad_soyad' => 'Oğuz Asil',
            'plaka' => '06 TSL 303',
            'arac_modeli' => 'Tesla Model 3 Highland',
            'bakiye' => 420.00,
            'bildirim_tercihi' => 'sms',
        ]);

        Surucu::create([
            'ad_soyad' => 'Ziya Eren Yılmaz',
            'plaka' => '35 ELR 108',
            'arac_modeli' => 'Škoda Elroq 85',
            'bakiye' => 140.00,
            'bildirim_tercihi' => 'arac_ekrani',
        ]);

        // Başlangıç şarj kayıtları (Observer ve Factory otomatik çalışır)
        SarjIslemi::create([
            'surucu_id' => $emre->id,
            'tarife_tipi' => 'hizli',
            'enerji_kwh' => 30,
            'birim_fiyat' => 11,
            'toplam_tutar' => 330,
            'istasyon_kodu' => 'DC-SUPER-01',
        ]);

        SarjIslemi::create([
            'surucu_id' => $mert->id,
            'tarife_tipi' => 'standart',
            'enerji_kwh' => 25,
            'birim_fiyat' => 7,
            'toplam_tutar' => 175,
            'istasyon_kodu' => 'AC-AVM-03',
        ]);
    }
}