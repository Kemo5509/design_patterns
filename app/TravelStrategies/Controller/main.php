<?php

namespace App\TravelStrategies\Controller;

class Controller
{
    public function __construct(private TransportationContext $transportationContext){
    }

    public function travel(string $vehicle){
        $this->vehicle = $this->transportationContext->setTravelStrategy($vehicle);

        $this->transportationContext->startJourney();
    }
}