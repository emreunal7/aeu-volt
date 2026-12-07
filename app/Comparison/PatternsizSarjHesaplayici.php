<?php

namespace App\Comparison;

class PatternsizSarjHesaplayici
{
    public function hesaplaVeMesajUret($tarifeTipi, $kwh, $kanal, $aracModeli)
    {
        if ($tarifeTipi === 'standart') {
            $birimFiyat = 7;
            $tarifeAdi = 'AC Standart Şarj (7 TL/kWh)';
            $toplam = round($kwh * 7, 2);
        } elseif ($tarifeTipi === 'hizli') {
            $birimFiyat = 11;
            $tarifeAdi = 'DC Süper Hızlı Şarj (11 TL/kWh)';
            $toplam = round($kwh * 11, 2);
        } elseif ($tarifeTipi === 'gece') {
            $birimFiyat = 5;
            $tarifeAdi = 'Gece Ekonomik Tarife (5 TL/kWh)';
            $toplam = round($kwh * 5, 2);
        } else {
            $birimFiyat = 7;
            $tarifeAdi = 'Varsayılan Tarife';
            $toplam = round($kwh * 7, 2);
        }

        if ($kanal === 'sms') {
            $mesaj = "[SMS] {$aracModeli} için {$kwh} kWh şarj ücreti: {$toplam} TL.";
        } elseif ($kanal === 'arac_ekrani') {
            $mesaj = "[ARAÇ EKRANI - {$aracModeli}] {$kwh} kWh yüklendi, tutar: {$toplam} TL.";
        } else {
            $mesaj = "[MOBİL UYGULAMA] {$aracModeli} şarj tamamlandı: {$toplam} TL.";
        }

        return [
            'tarife_adi' => $tarifeAdi,
            'birim_fiyat' => $birimFiyat,
            'toplam_tutar' => $toplam,
            'mesaj' => $mesaj,
        ];
    }
}