<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Initiatechars;


class InitiateTableRowAdded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $inichars;
    /**
     * Create a new event instance.
     */
    public function __construct(Initiatechars $inichars)
    {
        $this->inichars = $inichars;
        $this->testakion();
    }


    public function testakion(){
         info('1'.$this->inichars . "ave");
     }
    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    // public function broadcastOn(): array
    // {
    //     return [
    //         new PrivateChannel('channel-name'),
    //     ];
    // }
}
