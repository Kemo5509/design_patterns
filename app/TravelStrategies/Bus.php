<?php

namespace App\TravelStrategies;

class Bus implements Vehicle
{
    public function travel(): void
    {
        $this->bringLuggage();
        $this->purchaseTicket();
    }

    public function bringLuggage()
    {
        return 'Bringing all your luggage that suit the bus capacity done';
    }

    public function purchaseTicket()
    {
        return 'Purchasing ticket done';
    }


}