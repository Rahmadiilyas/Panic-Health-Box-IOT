<?php

namespace App\Events;

use App\Models\Reading;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReadingCreated implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public $reading;

    public function __construct(Reading $reading)
    {
        $this->reading = $reading;
    }

    public function broadcastOn()
    {
        return new Channel('readings');
    }

    public function broadcastAs()
    {
        return 'reading.created';
    }
}