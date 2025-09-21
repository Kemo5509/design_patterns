<?php

namespace App\Transportation;

use App\TravelStrategies\Interfaces\Vehicle;

class TransportationContext
{

    //Bad Code, Open/Closed Principle Violation, Single Responsibility Principle Violation, Code Duplication 
    
    // public function startJourney(string $vehicle): string 
    // { 
    //     $this->bringLuggage($vehicle);

    //     if($vehicle = 'airplane') { 
    //         $this->checkInLuggage(); 
    //         $this->checkInBoardingPass(); 
    //     } 
        
    //     else if ($vehicle = 'bus') { 
    //         $this->purchaseTicket(); 
    //     }

    //     else if ($vehicle = 'personalTransport') { 
    //         $this->checkForFuelAndOil(); 
    //         $this->navigateToDestination(); 
    //     }
        
    //     return "Enjoying your travel with $vehicle"; 
    // }
    
    // public function bringLuggage(string $vehicle): string { 

    //     if ($vehicle = 'airplane') { 
    //         return "Bringing all your luggage that suit the airplane capacity"; 
    //     }
        
    //     else if ($vehicle = 'bus') { 
    //         return "Bringing all your luggage that suit the bus capacity"; 
    //     }
        
    //     else if ($vehicle = 'personalTransport') { 
    //         return "Bringing all your luggage that suit the personal transport capacity"; 
    //     }
        
    //     throw new \Exception("Vehicle not found"); 
    // }

    // public function checkInLuggage(): string { 
    //     return "Checking in luggage done"; 
    // }

    // public function checkInBoardingPass(): string { 
    //     return "Checking in boarding pass done"; 
    // }

    // public function purchaseTicket(): string { 
    //     return "Purchasing ticket done"; 
    // }
    // public function checkForFuelAndOil(): string { 
    //     return "Checking for fuel and oil done"; 
    // }

    // public function navigateToDestination(): string { 
    //     return "Navigating to destination done"; 
    // }

// -----------------------RIGHT SOLUTION-------------------------------------

    // private Vehicle $vehicle;

    // public function setTravelStrategy(string $vehicle): void
    // {
    //     $this->vehicle = match ($vehicle) {
    //         'bus' => new Bus(),
    //         'airplane' => new Airplane(),
    //         'personalTransport' => new PersonalTransport(),
    //     };
    // }

    // public function startJourney(): string
    // {
    //     $this->vehicle->travel();

    //     return "Enjoying your travel with $vehicle";
    // }

}
