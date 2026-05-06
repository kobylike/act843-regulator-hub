<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewReportReceived implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $reportId;

    public function __construct($reportId)
    {
        $this->reportId = $reportId;
    }

    public function broadcastOn()
    {
        return new Channel('reports');
    }

    public function broadcastAs()
    {
        return 'NewReportReceived';
    }
}
