<?php

namespace Saif\ErrorNotifier;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Saif\ErrorNotifier\Mail\ErrorOccurredMail;
use Throwable;

class ErrorNotifierService
{
    public function handle(Throwable $exception): void
    {
        if (! $this->shouldSend($exception)) {
            return;
        }

        $recipients = config('error-notifier.recipients', []);

        if (empty($recipients)) {
            return;
        }

        $context = $this->buildContext($exception);

        if ($this->isThrottled($exception)) {
            return;
        }

        $this->throttle($exception);

        try {
            Mail::to($recipients)->send(new ErrorOccurredMail($exception, $context));
        } catch (Throwable) {
            // Never let the notifier itself crash the application
        }
    }

    private function shouldSend(Throwable $exception): bool
    {
        $ignored = config('error-notifier.ignore', []);

        foreach ($ignored as $ignoredClass) {
            if ($exception instanceof $ignoredClass) {
                return false;
            }
        }

        return true;
    }

    private function isThrottled(Throwable $exception): bool
    {
        $minutes = (int) config('error-notifier.throttle_minutes', 5);

        if ($minutes <= 0) {
            return false;
        }

        return Cache::has($this->throttleKey($exception));
    }

    private function throttle(Throwable $exception): void
    {
        $minutes = (int) config('error-notifier.throttle_minutes', 5);

        if ($minutes <= 0) {
            return;
        }

        Cache::put($this->throttleKey($exception), true, now()->addMinutes($minutes));
    }

    private function throttleKey(Throwable $exception): string
    {
        return 'error_notifier:' . md5(get_class($exception) . $exception->getMessage());
    }

    private function buildContext(Throwable $exception): array
    {
        $context = [
            'environment' => app()->environment(),
            'app_name'    => config('app.name'),
            'app_url'     => config('app.url'),
            'occurred_at' => now()->toDateTimeString(),
            'php_version' => PHP_VERSION,
            'request'     => null,
            'user'        => null,
        ];

        if (app()->runningInConsole()) {
            $context['running_in'] = 'console';
        } else {
            $context['running_in'] = 'web';
            $context['request']    = $this->buildRequestContext();
            $context['user']       = $this->buildUserContext();
        }

        return $context;
    }

    private function buildRequestContext(): array
    {
        $request = request();

        $input = $request->all();

        if (config('error-notifier.include_input')) {
            $hidden = config('error-notifier.hidden_fields', []);
            foreach ($hidden as $field) {
                if (array_key_exists($field, $input)) {
                    $input[$field] = '***';
                }
            }
        } else {
            $input = [];
        }

        return [
            'url'     => $request->fullUrl(),
            'method'  => $request->method(),
            'ip'      => $request->ip(),
            'headers' => [
                'user-agent' => $request->userAgent(),
                'referer'    => $request->headers->get('referer'),
            ],
            'input' => $input,
        ];
    }

    private function buildUserContext(): ?array
    {
        try {
            $user = auth()->user();

            if (! $user) {
                return null;
            }

            return [
                'id'    => $user->getKey(),
                'email' => $user->email ?? null,
                'name'  => $user->name ?? null,
            ];
        } catch (Throwable) {
            return null;
        }
    }
}
