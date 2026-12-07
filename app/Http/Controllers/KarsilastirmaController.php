<?php

namespace App\Http\Controllers;

use App\Comparison\PatternsizSarjHesaplayici;
use App\Patterns\Factory\BildirimFabrikasi;
use App\Patterns\Strategy\SarjFiyatHesaplayici;
use Illuminate\Http\Request;

class KarsilastirmaController extends Controller
{
    public function index(Request $request)
    {
        $tarifeTipi = $request->get('tarife_tipi', 'hizli');
        $kwh = (float) $request->get('enerji_kwh', 40);
        $kanal = $request->get('kanal', 'arac_ekrani');
        $aracModeli = $request->get('arac_modeli', 'Tesla Model Y Long Range');

        // 1) Pattern Olmadan (if/elseif):
        $patternsiz = new PatternsizSarjHesaplayici();
        $patternsizSonuc = $patternsiz->hesaplaVeMesajUret($tarifeTipi, $kwh, $kanal, $aracModeli);

        // 2) Strategy + Factory İle:
        $strateji = SarjFiyatHesaplayici::tarifeStratejisiGetir($tarifeTipi);
        $hesaplayici = new SarjFiyatHesaplayici($strateji);
        $toplamTutar = $hesaplayici->toplamTutarHesapla($kwh);

        $ornekSurucu = (object) ['ad_soyad' => 'Ali Emre Ünal', 'plaka' => '34 AEU 284', 'arac_modeli' => $aracModeli];
        $ornekIslem = (object) ['enerji_kwh' => $kwh, 'toplam_tutar' => $toplamTutar, 'istasyon_kodu' => 'DC-SUPER-01'];

        $bildirim = BildirimFabrikasi::olustur($kanal);
        $patternliSonuc = [
            'tarife_adi' => $hesaplayici->tarifeAdiAl(),
            'birim_fiyat' => $hesaplayici->birimFiyatAl(),
            'toplam_tutar' => $toplamTutar,
            'mesaj' => $bildirim->mesajOlustur($ornekSurucu, $ornekIslem, 500),
            'kullanilan_strateji_sinifi' => class_basename($strateji),
            'kullanilan_bildirim_sinifi' => class_basename($bildirim),
        ];

        return view('karsilastirma.index', [
            'secilen' => ['tarife_tipi' => $tarifeTipi, 'enerji_kwh' => $kwh, 'kanal' => $kanal, 'arac_modeli' => $aracModeli],
            'patternsizSonuc' => $patternsizSonuc,
            'patternliSonuc' => $patternliSonuc,
        ]);
    }
}