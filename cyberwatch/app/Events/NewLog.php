<?php

namespace App\Events;

use App\Models\SecurityLog;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewLog implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $log;

    public function __construct(SecurityLog $log)
    {
        $this->log = $log;
    }

    public function broadcastOn()
    {
        return new Channel('security-logs');
    }

    public function broadcastAs()
    {
        return 'new-log';
    }
}