<?php

namespace Samaun\Notify\Concerns;

use Samaun\Notify\NotifyManager;

trait InteractsWithNotify
{
    protected function notify(): NotifyManager
    {
        return app(NotifyManager::class);
    }

    protected function dispatchNotify(string $type, string $message, array $options = []): void
    {
        $this->dispatch('samaun-notify', toast: array_merge([
            'id' => uniqid('notify_', true),
            'type' => $type,
            'message' => $message,
            'duration' => config('notify.duration', 4500),
            'position' => config('notify.position', 'top-right'),
        ], $options));
    }
}