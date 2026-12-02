<?php

use Samaun\Notify\NotifyManager;

if (! function_exists('notify')) {
    function notify(): NotifyManager
    {
        return app(NotifyManager::class);
    }
}