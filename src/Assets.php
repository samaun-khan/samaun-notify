<?php

namespace Samaun\Notify;

class Assets
{
    public static function css(): string
    {
        return '<link rel="stylesheet" href="'.self::asset('notify.css').'">';
    }

    public static function js(): string
    {
        return '<script src="'.self::asset('notify.js').'" defer></script>';
    }

    public static function render(): string
    {
        $items = app(NotifyManager::class)->pull();
        $json = json_encode($items, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        return '<script>window.__SAMAUN_NOTIFY_QUEUE__ = '.($json ?: '[]').';</script>';
    }

    private static function asset(string $file): string
    {
        return asset('vendor/samaun-notify/'.$file);
    }
}