@extends('layouts.app')

@section('title', 'Şarj Paneli — AEU-VOLT EV Konsolu')

@section('content')
    <section class="ledger-strip" aria-label="İstasyon özeti">
        <div class="ledger-item">
            <div class="ledger-label">Kayıtlı Araç</div>
            <div class="ledger-value num">{{ $istatistikler['toplam_surucu'] }}<span class="ledger-unit">araç</span></div>
        </div>
        <div class="ledger-item">
            <div class="ledger-label">Tamamlanan Şarj</div>
            <div class="ledger-value num">{{ $istatistikler['toplam_islem'] }}<span class="ledger-unit">oturum</span></div>
        </div>
        <div class="ledger-item">
            <div class="ledger-label">Aktarılan Enerji</div>
            <div class="ledger-value num">{{ number_format($istatistikler['toplam_kwh'], 1) }}<span
                    class="ledger-unit">kWh</span></div>
        </div>
        <div class="ledger-item">
            <div class="ledger-label">Toplam Tahsilat</div>
            <div class="ledger-value num">{{ number_format($istatistikler['toplam_gelir'], 2) }}<span
                    class="ledger-unit">TL</span></div>
        </div>
    </section>

    <div class="split-main">
        <section class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Kayıtlı Sürücüler ve Araçlar</h2>
                <div class="panel-tools">
                    <input type="search" id="surucu-ara" class="search-input" placeholder="Sürücü, araç veya plaka ara..." aria-label="Sürücü ara">
                    <span class="panel-tag">Repository + DI</span>
                </div>
            </div>

            <table class="data-table" id="surucu-tablosu">
                <thead>
                    <tr>
                        <th>Sürücü &amp; Araç</th>
                        <th>Plaka</th>
                        <th>Bildirim</th>
                        <th>Bakiye</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suruculer as $surucu)
                        <tr>
                            <td>
                                <div style="font-weight:600;">{{ $surucu->ad_soyad }}</div>
                                <div style="font-size:12px; color:var(--muted);">{{ $surucu->arac_modeli }}</div>
                            </td>
                            <td><span class="plate">{{ $surucu->plaka }}</span></td>
                            <td>
                                <span class="channel-pill">
                                    @if($surucu->bildirim_tercihi === 'arac_ekrani')
                                        Araç Ekranı
                                    @elseif($surucu->bildirim_tercihi === 'sms')
                                        SMS
                                    @else
                                        Mobil
                                    @endif
                                </span>
                            </td>
                            <td class="num {{ $surucu->bakiye < 100 ? 'balance-low' : 'balance-ok' }}">
                                {{ number_format($surucu->bakiye, 2) }} TL
                            </td>
                            <td>
                                <div class="row-actions">
                                    <form action="{{ route('bakiye.yukle', $surucu->id) }}" method="POST" class="topup-form">
                                        @csrf
                                        <input type="number" name="tutar" value="250" min="10" step="10" required
                                            aria-label="Yüklenecek tutar">
                                        <button type="submit" class="btn-secondary">Yükle</button>
                                    </form>
                                    <form action="{{ route('surucu.sil', $surucu->id) }}" method="POST"
                                        onsubmit="return confirm('{{ addslashes($surucu->ad_soyad) }} ({{ addslashes($surucu->plaka) }}) ve tüm şarj geçmişi silinsin mi?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-ghost" title="Sürücüyü sil">Sil</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <details class="details-box">
                <summary>+ Yeni sürücü ve araç ekle</summary>
                <form action="{{ route('surucu.ekle') }}" method="POST" style="margin-top:14px;">
                    @csrf
                    <div class="field-row">
                        <div class="field">
                            <label for="ad_soyad">Ad Soyad</label>
                            <input id="ad_soyad" type="text" name="ad_soyad" placeholder="Örn: Berk Yılmaz" required>
                        </div>
                        <div class="field">
                            <label for="plaka">Plaka</label>
                            <input id="plaka" type="text" name="plaka" placeholder="Örn: 34 EV 2026" required>
                        </div>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label for="arac_modeli">Araç Modeli</label>
                            <input id="arac_modeli" type="text" name="arac_modeli" placeholder="Örn: Škoda Enyaq iV 80"
                                required>
                        </div>
                        <div class="field">
                            <label for="bakiye">Başlangıç Bakiyesi (TL)</label>
                            <input id="bakiye" type="number" name="bakiye" value="500" min="0" required>
                        </div>
                    </div>
                    <div class="field">
                        <label for="bildirim_tercihi">Bildirim Kanalı</label>
                        <select id="bildirim_tercihi" name="bildirim_tercihi">
                            <option value="arac_ekrani">Araç İçi Multimedya Ekranı</option>
                            <option value="mobil">Mobil Uygulama</option>
                            <option value="sms">SMS</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Sürücüyü Kaydet</button>
                </form>
            </details>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Şarj İşlemi Başlat</h2>
                <span class="panel-tag">Strategy Pattern</span>
            </div>
            <div class="panel-body">
                <form action="{{ route('sarj.baslat') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="surucu_id">Sürücü ve Araç</label>
                        <select id="surucu_id" name="surucu_id" required>
                            @foreach($suruculer as $surucu)
                                <option value="{{ $surucu->id }}" data-bakiye="{{ $surucu->bakiye }}">
                                    {{ $surucu->ad_soyad }} — {{ $surucu->arac_modeli }}
                                    ({{ number_format($surucu->bakiye, 2) }} TL)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Şarj Tarifesi</label>
                        <div class="tariff-grid" id="tarife-kartlari">
                            <label class="tariff-card">
                                <input type="radio" name="tarife_tipi" value="standart" data-fiyat="7">
                                <span class="tariff-name">AC Standart</span>
                                <span class="tariff-rate">7 TL / kWh</span>
                                <span class="tariff-sub">Günlük AC</span>
                            </label>
                            <label class="tariff-card is-selected">
                                <input type="radio" name="tarife_tipi" value="hizli" data-fiyat="11" checked>
                                <span class="tariff-name">DC Hızlı</span>
                                <span class="tariff-rate">11 TL / kWh</span>
                                <span class="tariff-sub">Süper Hızlı</span>
                            </label>
                            <label class="tariff-card">
                                <input type="radio" name="tarife_tipi" value="gece" data-fiyat="5">
                                <span class="tariff-name">Gece</span>
                                <span class="tariff-rate">5 TL / kWh</span>
                                <span class="tariff-sub">Ekonomik</span>
                            </label>
                        </div>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="enerji_kwh">Enerji Miktarı (kWh)</label>
                            <input id="enerji_kwh" type="number" name="enerji_kwh" value="30" min="1" max="200" step="1"
                                required>
                            <div class="kwh-presets" id="kwh-presets">
                                <button type="button" class="kwh-chip" data-kwh="15">15</button>
                                <button type="button" class="kwh-chip is-active" data-kwh="30">30</button>
                                <button type="button" class="kwh-chip" data-kwh="50">50</button>
                                <button type="button" class="kwh-chip" data-kwh="75">75</button>
                            </div>
                        </div>
                        <div class="field">
                            <label for="istasyon_kodu">Şarj Ünitesi</label>
                            <select id="istasyon_kodu" name="istasyon_kodu">
                                <option value="DC-SUPER-01" data-kw="250">DC-SUPER-01 (250 kW)</option>
                                <option value="DC-HIZLI-02" data-kw="150">DC-HIZLI-02 (150 kW)</option>
                                <option value="AC-AVM-03" data-kw="22">AC-AVM-03 (22 kW)</option>
                            </select>
                        </div>
                    </div>

                    <div id="sarj-onizleme" class="preview-strip">
                        <div class="preview-col">
                            <span class="preview-label">Tahmini Tutar</span>
                            <span id="onizleme-tutar" class="preview-val num">330.00 TL</span>
                        </div>
                        <div class="preview-col center">
                            <span class="preview-label">Tahmini Süre</span>
                            <span id="onizleme-sure" class="preview-val num">~7 dk</span>
                        </div>
                        <div class="preview-col right">
                            <span class="preview-label">İşlem Sonrası</span>
                            <span id="onizleme-kalan" class="preview-val num">—</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="width:100%;">Şarjı Tamamla ve Tahsil
                        Et</button>
                </form>

                <script>
                    (function () {
                        var surucuEl = document.getElementById('surucu_id');
                        var tarifeInputs = document.querySelectorAll('input[name="tarife_tipi"]');
                        var kwhEl = document.getElementById('enerji_kwh');
                        var istasyonEl = document.getElementById('istasyon_kodu');
                        var kwhChips = document.querySelectorAll('#kwh-presets .kwh-chip');
                        var boxEl = document.getElementById('sarj-onizleme');
                        var tutarEl = document.getElementById('onizleme-tutar');
                        var sureEl = document.getElementById('onizleme-sure');
                        var kalanEl = document.getElementById('onizleme-kalan');

                        function formatSure(dk) {
                            if (dk < 60) return '~' + dk + ' dk';
                            var saat = Math.floor(dk / 60);
                            var kalanDk = dk % 60;
                            return '~' + saat + ' sa ' + (kalanDk > 0 ? kalanDk + ' dk' : '');
                        }

                        function guncelle() {
                            if (!surucuEl || !kwhEl || !istasyonEl) return;
                            var sOpt = surucuEl.options[surucuEl.selectedIndex];
                            var iOpt = istasyonEl.options[istasyonEl.selectedIndex];
                            var aktifTarife = document.querySelector('input[name="tarife_tipi"]:checked');

                            var bakiye = parseFloat(sOpt ? sOpt.getAttribute('data-bakiye') : 0) || 0;
                            var fiyat = parseFloat(aktifTarife ? aktifTarife.getAttribute('data-fiyat') : 0) || 0;
                            var kw = parseFloat(iOpt ? iOpt.getAttribute('data-kw') : 22) || 22;
                            var kwh = Math.max(0, parseFloat(kwhEl.value) || 0);

                            var tutar = kwh * fiyat;
                            var kalan = bakiye - tutar;
                            var sureDk = Math.max(1, Math.round((kwh / kw) * 60));

                            tutarEl.textContent = tutar.toFixed(2) + ' TL';
                            sureEl.textContent = kwh > 0 ? formatSure(sureDk) : '—';

                            if (kalan < 0) {
                                boxEl.classList.add('is-low');
                                kalanEl.textContent = kalan.toFixed(2) + ' TL (Yetersiz)';
                            } else {
                                boxEl.classList.remove('is-low');
                                kalanEl.textContent = kalan.toFixed(2) + ' TL';
                            }

                            tarifeInputs.forEach(function (inp) {
                                inp.closest('.tariff-card').classList.toggle('is-selected', inp.checked);
                            });
                            kwhChips.forEach(function (chip) {
                                chip.classList.toggle('is-active', parseFloat(chip.getAttribute('data-kwh')) === kwh);
                            });
                        }

                        if (surucuEl) surucuEl.addEventListener('change', guncelle);
                        if (istasyonEl) istasyonEl.addEventListener('change', guncelle);
                        if (kwhEl) kwhEl.addEventListener('input', guncelle);
                        tarifeInputs.forEach(function (inp) {
                            inp.addEventListener('change', guncelle);
                        });
                        kwhChips.forEach(function (chip) {
                            chip.addEventListener('click', function () {
                                kwhEl.value = chip.getAttribute('data-kwh');
                                guncelle();
                            });
                        });
                        guncelle();

                        // Sürücü tablosu arama filtresi
                        var araEl = document.getElementById('surucu-ara');
                        var tabloEl = document.getElementById('surucu-tablosu');
                        if (araEl && tabloEl) {
                            araEl.addEventListener('input', function () {
                                var q = araEl.value.trim().toLocaleLowerCase('tr-TR');
                                var rows = tabloEl.querySelectorAll('tbody tr');
                                rows.forEach(function (row) {
                                    var text = row.textContent.toLocaleLowerCase('tr-TR');
                                    row.style.display = text.indexOf(q) !== -1 ? '' : 'none';
                                });
                            });
                        }
                    })();
                </script>

                <div
                    style="margin-top:16px; padding-top:14px; border-top:1px solid var(--border-soft); font-size:12.5px; color:var(--muted);">
                    İşlem onaylandığında ücret <strong style="color:var(--ink);">Strategy</strong> sınıfıyla hesaplanır;
                    kayıt oluştuğunda <strong style="color:var(--ink);">Observer</strong> bakiyeyi otomatik düşürür ve
                    <strong style="color:var(--ink);">Factory</strong> sürücünün seçtiği kanaldan bildirim üretir.
                </div>
            </div>
        </section>
    </div>

    <div class="split-equal">
        <section class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Son Şarj İşlemleri</h2>
                <span class="panel-tag">sarj_islemleri</span>
            </div>
            @if($sarjIslemleri->isEmpty())
                <div class="panel-body" style="color:var(--muted);">Henüz şarj işlemi bulunmuyor.</div>
            @else
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Araç &amp; İstasyon</th>
                            <th>Tarife</th>
                            <th>Enerji</th>
                            <th>Tutar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sarjIslemleri as $islem)
                            <tr>
                                <td>
                                    <div style="font-weight:600;">{{ $islem->surucu->arac_modeli ?? '-' }}</div>
                                    <div style="font-size:12px; color:var(--muted);">{{ $islem->surucu->ad_soyad ?? '-' }} ·
                                        {{ $islem->istasyon_kodu }}</div>
                                    <div class="time-meta">{{ $islem->created_at?->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</div>
                                </td>
                                <td><span class="channel-pill">{{ ucfirst($islem->tarife_tipi) }} ({{ $islem->birim_fiyat }}
                                        TL)</span></td>
                                <td class="num">{{ $islem->enerji_kwh }} kWh</td>
                                <td class="num" style="font-weight:600;">{{ number_format($islem->toplam_tutar, 2) }} TL</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2 class="panel-title">Otomatik Bildirim Kayıtları</h2>
                <span class="panel-tag">Observer + Factory</span>
            </div>
            @if($bildirimler->isEmpty())
                <div class="panel-body" style="color:var(--muted);">Şarj tamamlandığında bildirimler burada listelenir.</div>
            @else
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:110px;">Kanal</th>
                            <th>Mesaj İçeriği</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bildirimler as $log)
                            <tr>
                                <td>
                                    <span class="channel-pill">{{ strtoupper($log->kanal) }}</span>
                                    <div class="time-meta">{{ $log->created_at?->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</div>
                                </td>
                                <td style="font-size:12.5px; color:var(--ink);">{{ $log->mesaj }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    </div>
@endsection