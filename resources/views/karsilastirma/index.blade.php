@extends('layouts.app')

@section('title', 'Kod Karşılaştırması — AEU-VOLT EV Konsolu')

@section('content')
    <section class="panel" style="margin-bottom:22px;">
        <div class="panel-head">
            <h2 class="panel-title">Karşılaştırmalı Kod Analizi (Ödev Madde 6)</h2>
            <span class="panel-tag">Canlı Test</span>
        </div>
        <div class="panel-body">
            <form action="{{ route('karsilastirma.index') }}" method="GET" style="display:grid; grid-template-columns:1.25fr 1.2fr 0.7fr 1fr auto; gap:12px; align-items:end;">
                <div class="field" style="margin:0;">
                    <label for="arac_modeli">Test Aracı</label>
                    <select id="arac_modeli" name="arac_modeli">
                        <option value="Tesla Model Y Long Range" {{ $secilen['arac_modeli'] === 'Tesla Model Y Long Range' ? 'selected' : '' }}>Tesla Model Y Long Range</option>
                        <option value="Škoda Enyaq Coupé RS" {{ $secilen['arac_modeli'] === 'Škoda Enyaq Coupé RS' ? 'selected' : '' }}>Škoda Enyaq Coupé RS</option>
                        <option value="Tesla Model 3 Highland" {{ $secilen['arac_modeli'] === 'Tesla Model 3 Highland' ? 'selected' : '' }}>Tesla Model 3 Highland</option>
                        <option value="Škoda Elroq 85" {{ $secilen['arac_modeli'] === 'Škoda Elroq 85' ? 'selected' : '' }}>Škoda Elroq 85</option>
                    </select>
                </div>
                <div class="field" style="margin:0;">
                    <label for="tarife_tipi">Şarj Tarifesi</label>
                    <select id="tarife_tipi" name="tarife_tipi">
                        <option value="standart" {{ $secilen['tarife_tipi'] === 'standart' ? 'selected' : '' }}>AC Standart (7 TL/kWh)</option>
                        <option value="hizli" {{ $secilen['tarife_tipi'] === 'hizli' ? 'selected' : '' }}>DC Süper Hızlı (11 TL/kWh)</option>
                        <option value="gece" {{ $secilen['tarife_tipi'] === 'gece' ? 'selected' : '' }}>Gece Ekonomik (5 TL/kWh)</option>
                    </select>
                </div>
                <div class="field" style="margin:0;">
                    <label for="enerji_kwh">Enerji (kWh)</label>
                    <input id="enerji_kwh" type="number" name="enerji_kwh" value="{{ $secilen['enerji_kwh'] }}" min="1" max="200">
                </div>
                <div class="field" style="margin:0;">
                    <label for="kanal">Bildirim Kanalı</label>
                    <select id="kanal" name="kanal">
                        <option value="arac_ekrani" {{ $secilen['kanal'] === 'arac_ekrani' ? 'selected' : '' }}>Araç Ekranı</option>
                        <option value="sms" {{ $secilen['kanal'] === 'sms' ? 'selected' : '' }}>SMS</option>
                        <option value="mobil" {{ $secilen['kanal'] === 'mobil' ? 'selected' : '' }}>Mobil Uygulama</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary">Karşılaştır</button>
            </form>
        </div>
    </section>

    <div class="split-equal">
        <section class="panel" style="border-top:3px solid var(--danger);">
            <div class="panel-head">
                <h2 class="panel-title">1. Design Pattern Olmadan (if / elseif)</h2>
                <span class="panel-tag">PatternsizSarjHesaplayici</span>
            </div>
            <div class="panel-body">
                <p style="margin:0; font-size:13px; color:var(--muted);">
                    Tarife hesaplama ve bildirim üretme mantığı tek bir metodun içine koşullu bloklarla yerleştirilmiştir.
                </p>
                <div class="code-block">if ($tarifeTipi === 'standart') {
    $toplam = round($kwh * 7, 2);
} elseif ($tarifeTipi === 'hizli') {
    $toplam = round($kwh * 11, 2);
} elseif ($tarifeTipi === 'gece') {
    $toplam = round($kwh * 5, 2);
}
// Yeni tarife eklendiğinde bu sınıfı değiştirmek gerekir.</div>
                <div class="result-box result-plain">
                    <div><strong>Hesaplanan Tutar:</strong> <span class="num">{{ number_format($patternsizSonuc['toplam_tutar'], 2) }} TL</span> ({{ $patternsizSonuc['tarife_adi'] }})</div>
                    <div style="margin-top:5px;"><strong>Üretilen Mesaj:</strong> {{ $patternsizSonuc['mesaj'] }}</div>
                </div>
            </div>
        </section>

        <section class="panel" style="border-top:3px solid var(--accent);">
            <div class="panel-head">
                <h2 class="panel-title">2. Strategy + Factory Pattern İle</h2>
                <span class="panel-tag">{{ $patternliSonuc['kullanilan_strateji_sinifi'] }}</span>
            </div>
            <div class="panel-body">
                <p style="margin:0; font-size:13px; color:var(--muted);">
                    Her tarife ve bildirim kanalı kendi sınıfındadır; hesaplayıcı içinde koşullu dallanma bulunmaz.
                </p>
                <div class="code-block">$strateji = SarjFiyatHesaplayici::tarifeStratejisiGetir($tarifeTipi);
$hesaplayici = new SarjFiyatHesaplayici($strateji);
$toplam = $hesaplayici->toplamTutarHesapla($kwh);

$bildirim = BildirimFabrikasi::olustur($kanal);
// Yeni tarife için mevcut kodlara dokunulmaz.</div>
                <div class="result-box result-accent">
                    <div><strong>Çalışan Sınıflar:</strong> <code>{{ $patternliSonuc['kullanilan_strateji_sinifi'] }}</code> + <code>{{ $patternliSonuc['kullanilan_bildirim_sinifi'] }}</code></div>
                    <div style="margin-top:5px;"><strong>Hesaplanan Tutar:</strong> <span class="num">{{ number_format($patternliSonuc['toplam_tutar'], 2) }} TL</span> ({{ $patternliSonuc['tarife_adi'] }})</div>
                    <div style="margin-top:5px;"><strong>Üretilen Mesaj:</strong> {{ $patternliSonuc['mesaj'] }}</div>
                </div>
            </div>
        </section>
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2 class="panel-title">5 Kriterde Mimari Değerlendirme</h2>
            <span class="panel-tag">SOLID Karşılaştırması</span>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:20%;">Kriter</th>
                    <th style="width:40%;">Design Pattern Olmadan (if / elseif)</th>
                    <th style="width:40%;">Strategy + Factory Pattern İle</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight:600;">1. Kod Okunabilirliği</td>
                    <td>Tarife ve kanal sayısı arttıkça tek metot karmaşık ve uzun bir blok haline gelir.</td>
                    <td>Her tarife ve bildirim kanalı 15–20 satırlık kendi küçük sınıfında okunur.</td>
                </tr>
                <tr>
                    <td style="font-weight:600;">2. Sürdürülebilirlik</td>
                    <td>Bir tarifeyi güncellerken aynı metot içindeki diğer tarifeleri bozma riski vardır.</td>
                    <td>Sınıflar izoledir; bir tarifedeki değişiklik diğer sınıfları etkilemez.</td>
                </tr>
                <tr>
                    <td style="font-weight:600;">3. Genişletilebilirlik</td>
                    <td>Yeni bir tarife için çalışan sınıfı değiştirmek gerekir (Open/Closed ihlali).</td>
                    <td>Eski kodlara dokunmadan <code>TarifeStrategyInterface</code> uygulayan yeni sınıf eklenir.</td>
                </tr>
                <tr>
                    <td style="font-weight:600;">4. Bağımlılık Yönetimi</td>
                    <td>Ana sınıf tüm somut tarife kurallarına ve mesaj formatlarına sıkı bağımlıdır.</td>
                    <td>Ana hesaplayıcı yalnızca soyut arayüz sözleşmelerine bağlıdır (gevşek bağımlılık).</td>
                </tr>
                <tr>
                    <td style="font-weight:600;">5. Kod Tekrarları</td>
                    <td>Farklı sayfalarda aynı tarife <code>if/elseif</code> kontrolleri tekrar tekrar kopyalanır.</td>
                    <td>Strateji ve Fabrika sınıfları projenin her yerinden tek satırda yeniden kullanılır.</td>
                </tr>
            </tbody>
        </table>
    </section>
@endsection
