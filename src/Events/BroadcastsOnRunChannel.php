<?php

namespace Mralston\Diagnostics\Events;

use Illuminate\Broadcasting\PrivateChannel;

trait BroadcastsOnRunChannel
{
    /** @return array<int, PrivateChannel> */
    public function broadcastOn(): array
    {
        return [new PrivateChannel('diagnostics.run.'.$this->run->id)];
    }

    public function broadcastAs(): string
    {
        return class_basename(static::class);
    }

    public function broadcastWhen(): bool
    {
        return (bool) config('diagnostics.broadcast.enabled', true);
    }

    /**
     * In "ping" mode a payload carries ids, statuses and counts but no text
     * written by a check (summaries, finding messages) and nothing naming the
     * subject, for hosts whose broadcaster must not carry personal data. The
     * listener fetches the rest from the API.
     */
    protected function pingsOnly(): bool
    {
        return config('diagnostics.broadcast.payload', 'full') === 'ping';
    }
}
