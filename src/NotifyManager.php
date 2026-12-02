<?php

namespace Samaun\Notify;

use Illuminate\Contracts\Session\Session;

class NotifyManager
{
    private array $queue = [];

    public function __construct(private readonly Session $session) {}

    public function success(string $message, array $options = []): self { return $this->push('success', $message, $options); }
    public function info(string $message, array $options = []): self { return $this->push('info', $message, $options); }
    public function warning(string $message, array $options = []): self { return $this->push('warning', $message, $options); }
    public function error(string $message, array $options = []): self { return $this->push('error', $message, $options); }
    public function loading(string $message, array $options = []): self { return $this->push('loading', $message, $options); }
    public function toast(string $message, array $options = []): self { return $this->push('info', $message, $options); }

    public function custom(string $type, string $message, array $options = []): self
    {
        return $this->push($type, $message, $options);
    }

    public function push(string $type, string $message, array $options = []): self
    {
        $defaults = config("notify.types.{$type}", config('notify.types.info', []));
        $item = array_merge([
            'id' => bin2hex(random_bytes(8)),
            'type' => $type,
            'message' => $message,
            'title' => null,
            'duration' => config('notify.duration', 4500),
            'position' => config('notify.position', 'top-right'),
            'accent' => $defaults['accent'] ?? '#2563eb',
            'icon' => $defaults['icon'] ?? '•',
            'dismissible' => config('notify.dismissible', true),
            'progress' => config('notify.progress_bar', true),
            'theme' => config('notify.theme', 'light'),
            'action' => null,
        ], $options);

        $existing = $this->session->get('_samaun_notify', []);
        $this->session->flash('_samaun_notify', array_merge(
            is_array($existing) ? $existing : [],
            [$item]
        ));
        return $this;
    }

    public function pull(): array
    {
        $items = $this->session->get('_samaun_notify', []);
        $this->session->forget('_samaun_notify');
        $this->queue = [];
        return is_array($items) ? $items : [];
    }
}