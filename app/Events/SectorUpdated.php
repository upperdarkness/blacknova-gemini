<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SectorUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $sectorId, 
        public string $type, 
        public string $message
    ) {}

    public function broadcastOn(): array
    {
        return [new Channel('sector.' . $this->sectorId)];
    }
    
    public function broadcastAs(): string
    {
        return 'sector.activity';
    }
}