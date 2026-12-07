<?php

namespace App\Http\Controllers;

use App\Patterns\Repository\SarjRepositoryInterface;
use App\Patterns\Strategy\SarjFiyatHesaplayici;
use Illuminate\Http\Request;

class SarjController extends Controller
{
    private $depo;

    // Dependency Injection: Depoyu dışarıdan hazır alıyoruz!
    public function __construct(SarjRepositoryInterface $gelenDepo)
    {
        $this->depo = $gelenDepo;
    }

    public function index()
    {
        return view('sarj.index', [
            'suruculer' => $this->depo->tumSuruculeriGetir(),
            'sarjIslemleri' => $this->depo->sonSarjIslemleriniGetir(),
            'bildirimler' => $this->depo->sonBildirimleriGetir(),
            'istatistikler' => $this->depo->ozetIstatistikleriGetir(),
        ]);
    }

    public function sarjBaslat(Request $request)
    {
        $veriler = $request->validate([
            'surucu_id' => 'required|exists:suruculer,id',
            'tarife_tipi' => 'required|in:standart,hizli,gece',
            'enerji_kwh' => 'required|numeric|min:1|max:200',
            'istasyon_kodu' => 'required|string|max:30',
        ]);

        // 1) Repository ile sürücüyü bul:
        $surucu = $this->depo->surucuBul($veriler['surucu_id']);

        // 2) Strategy Pattern ile if/else olmadan fiyatı hesapla:
        $strateji = SarjFiyatHesaplayici::tarifeStratejisiGetir($veriler['tarife_tipi']);
        $hesaplayici = new SarjFiyatHesaplayici($strateji);

        $birimFiyat = $hesaplayici->birimFiyatAl();
        $toplamTutar = $hesaplayici->toplamTutarHesapla($veriler['enerji_kwh']);

        if ($surucu->bakiye < $toplamTutar) {
            return redirect('/')->with('hata', "Yetersiz bakiye! Gerekli: {$toplamTutar} TL, Mevcut: {$surucu->bakiye} TL.");
        }

        // 3) Kaydet -> Kaydedildiği an Observer + Factory OTOMATİK çalışır!
        $this->depo->sarjIslemiKaydet([
            'surucu_id' => $surucu->id,
            'tarife_tipi' => $veriler['tarife_tipi'],
            'enerji_kwh' => $veriler['enerji_kwh'],
            'birim_fiyat' => $birimFiyat,
            'toplam_tutar' => $toplamTutar,
            'istasyon_kodu' => $veriler['istasyon_kodu'],
        ]);

        return redirect('/')->with('basari', "{$surucu->arac_modeli} için {$veriler['enerji_kwh']} kWh şarj tamamlandı ({$toplamTutar} TL).");
    }

    public function surucuEkle(Request $request)
    {
        $veriler = $request->validate([
            'ad_soyad' => 'required|string|max:100',
            'plaka' => 'required|string|max:20|unique:suruculer,plaka',
            'arac_modeli' => 'required|string|max:100',
            'bakiye' => 'required|numeric|min:0|max:50000',
            'bildirim_tercihi' => 'required|in:mobil,sms,arac_ekrani',
        ]);

        $this->depo->surucuEkle($veriler);
        return redirect('/')->with('basari', "{$veriler['ad_soyad']} sisteme eklendi.");
    }

    public function bakiyeYukle(Request $request, $id)
    {
        $veriler = $request->validate(['tutar' => 'required|numeric|min:10|max:10000']);
        $surucu = $this->depo->bakiyeYukle($id, $veriler['tutar']);
        return redirect('/')->with('basari', "{$surucu->ad_soyad} cüzdanına {$veriler['tutar']} TL yüklendi.");
    }

    public function surucuSil($id)
    {
        $ad = $this->depo->surucuSil($id);
        return redirect('/')->with('basari', "{$ad} ve ilişkili şarj kayıtları sistemden silindi.");
    }
}