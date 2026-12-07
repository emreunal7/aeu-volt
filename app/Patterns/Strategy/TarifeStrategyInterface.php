<?php

namespace App\Patterns\Strategy;

interface TarifeStrategyInterface
{
    public function tutarhesapla($kwh);
    public function birimFiyatAl();
    public function tarifeAdiAl();

}