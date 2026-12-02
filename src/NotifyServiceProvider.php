<?php

namespace Samaun\Notify;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class NotifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/notify.php', 'notify');
        $this->app->singleton(NotifyManager::class, fn ($app) => new NotifyManager($app['session.store']));
        $this->app->alias(NotifyManager::class, 'notify');
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../config/notify.php' => config_path('notify.php')], 'notify-config');
        $this->publishes([
            __DIR__.'/../resources/css/notify.css' => public_path('vendor/samaun-notify/notify.css'),
            __DIR__.'/../resources/js/notify.js' => public_path('vendor/samaun-notify/notify.js'),
        ], 'notify-assets');

        Blade::directive('notifyCss', fn () => "<?php echo \\Samaun\\Notify\\Assets::css(); ?>");
        Blade::directive('notifyJs', fn () => "<?php echo \\Samaun\\Notify\\Assets::js(); ?>");
        Blade::directive('notify', fn () => "<?php echo \\Samaun\\Notify\\Assets::render(); ?>");
    }
}