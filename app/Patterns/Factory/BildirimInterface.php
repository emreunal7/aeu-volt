<?php

namespace App\Patterns\Factory;

interface BildirimInterface
{
    public function mesajOlustur($surucu, $sarjIslemi, $kalanBakiye);
    public function kanalAdiAl();
}