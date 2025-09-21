<?php

namespace App\TravelStrategies;

class PersonalTransport implements Vehicle
{
    public function travel(): void
    {
        $this->bringLuggage();
        $this->checkFuelAndOil();
        $this->navigate();
    }

    public function checkFuelAndOil()
    {
        return 'Checking fuel and oil done';
    }

    public function navigate()
    {
        return 'Navigating to the destination done';
    }

    public function bringLuggage()
    {
        return 'Bringing all your luggage done';
    }

}