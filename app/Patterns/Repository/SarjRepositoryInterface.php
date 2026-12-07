<?php

namespace App\Patterns\Repository;

interface SarjRepositoryInterface
{
    public function tumSuruculeriGetir();
    public function surucuBul($id);
    public function surucuEkle(array $veriler);
    public function bakiyeYukle($surucuId, $eklenenTutar);
    public function surucuSil($surucuId);
    public function sarjIslemiKaydet(array $veriler);
    public function sonSarjIslemleriniGetir($limit = 15);
    public function sonBildirimleriGetir($limit = 15);
    public function ozetIstatistikleriGetir();

}