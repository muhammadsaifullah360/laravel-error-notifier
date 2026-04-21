<?php

namespace Saif\ErrorNotifier;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\ServiceProvider;
use Throwable;

class ErrorNotifierServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/error-notifier.php',
            'error-notifier'
        );

        $this->app->singleton(ErrorNotifierService::class);
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/error-notifier.php' => config_path('error-notifier.php'),
        ], 'error-notifier-config');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/error-notifier'),
        ], 'error-notifier-views');

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'error-notifier');

        $this->registerExceptionReporter();
    }

    private function registerExceptionReporter(): void
    {
        if (! config('error-notifier.enabled')) {
            return;
        }

        $handler = $this->app->make(ExceptionHandler::class);

        $handler->reportable(function (Throwable $e) {
            $this->app->make(ErrorNotifierService::class)->handle($e);
        })->stop(); // false = don't stop propagation; keep default reporting too
    }
}
