<?php

namespace App\Listeners;

use App\Events\InitiateTableRowAdded;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
class InitTableListenerAdd
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //$Initiatechars = $event->inichars;

    }

    public function handle($event): void
    {   
    
        info("Init added");

    }
}
