<?php

namespace App\Patterns\Strategy;

use InvalidArgumentException;

class SarjFiyatHesaplayici
{

    private $strateji;

    public function __construct(TarifeStrategyInterface $secilenStrateji)
    {
        $this->strateji = $secilenStrateji;
    }

    public function toplamTutarHesapla($kwh)
    {
        return $this->strateji->tutarhesapla($kwh);
    }

    public function tarifeAdiAl()
    {
        return $this->strateji->tarifeAdiAl();
    }

    public function birimFiyatAl()
    {
        return $this->strateji->birimFiyatAl();
    }

    public static function tarifeStratejisiGetir($tarifeTipi)
    {

        $tarifeler = [
            'standart' => StandartSarjStrategy::class,
            'hizli' => HizliSarjStrategy::class,
            'gece' => GeceSarjStrategy::class,
        ];

        if (!isset($tarifeler[$tarifeTipi])) {

            throw new InvalidArgumentException("Geçersiz Tarife: =" . $tarifeTipi);

        }

        $sinifAdi = $tarifeler[$tarifeTipi];
        return new $sinifAdi();


    }




}