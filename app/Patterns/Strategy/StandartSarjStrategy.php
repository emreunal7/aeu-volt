<?php

namespace App\Patterns\Strategy;

class StandartSarjStrategy implements TarifeStrategyInterface
{
    public function tutarhesapla($kwh)
    {
        return round($kwh * 7, 2);
    }

    public function birimFiyatAl()
    {
        return 7;
    }

    public function tarifeAdiAl()
    {
        return 'AC Standart Sarj (7 TL/kWh)';

    }

}