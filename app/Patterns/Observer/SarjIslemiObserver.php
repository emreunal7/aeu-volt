<?php

namespace App\Patterns\Observer;

use App\Models\BildirimKaydi;
use App\Models\SarjIslemi;
use App\Patterns\Factory\BildirimFabrikasi;

class SarjIslemiObserver
{
    public function created(SarjIslemi $sarjIslemi): void
    {
        $surucu = $sarjIslemi->surucu;

        if (!$surucu) {
            return;
        }

        // 1) Sürücünün bakiyesinden şarj tutarını düşür:
        $yeniBakiye = round($surucu->bakiye - $sarjIslemi->toplam_tutar, 2);
        $surucu->bakiye = $yeniBakiye;
        $surucu->save();

        // 2) Factory Pattern ile sürücünün kanalına uygun mesajı üret:
        $bildirimNesnesi = BildirimFabrikasi::olustur($surucu->bildirim_tercihi);
        $mesaj = $bildirimNesnesi->mesajOlustur($surucu, $sarjIslemi, $yeniBakiye);

        if ($yeniBakiye < 100) {
            $mesaj .= ' ⚠️ UYARI: Cüzdan bakiyeniz 100 TL altına düştü!';
        }

        // 3) Bildirimi MySQL bildirim_kayitlari tablosuna kaydet:
        BildirimKaydi::create([
            'surucu_id' => $surucu->id,
            'sarj_islemi_id' => $sarjIslemi->id,
            'kanal' => $bildirimNesnesi->kanalAdiAl(),
            'mesaj' => $mesaj,
        ]);
    }
}