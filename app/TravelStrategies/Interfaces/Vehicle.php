<?php

namespace App\TravelStrategies\Interfaces;

interface Vehicle
{
    public function travel(): void;

    public function bringLuggage();
}