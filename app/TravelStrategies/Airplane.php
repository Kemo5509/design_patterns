<?php

namespace App\TravelStrategies;

class Airplane implements Vehicle
{
    public function travel(): void
    {
        $this->bringLuggage();
        $this->checkInBoardingPass();
        $this->checkInLuggage();
    }

    public function bringLuggage()
    {
        return 'Bringing all your luggage that suit the airplane capacity done';
    }

    public function checkInLuggage()
    {
        return 'Checking in luggage done';
    }

    public function checkInBoardingPass()
    {
        return 'Checking in boarding pass done';
    }

}
