<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enable Error Notifications
    |--------------------------------------------------------------------------
    | Set to false to disable all error email notifications globally.
    */
    'enabled' => env('ERROR_NOTIFIER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Recipient Email Addresses
    |--------------------------------------------------------------------------
    | List of email addresses that will receive error notification emails.
    | You can add multiple addresses.
    |
    | Example:
    |   'recipients' => [
    |       'admin@example.com',
    |       'dev@example.com',
    |   ],
    */
    'recipients' => array_filter(
        explode(',', env('ERROR_NOTIFIER_RECIPIENTS', ''))
    ),

    /*
    |--------------------------------------------------------------------------
    | From Address
    |--------------------------------------------------------------------------
    | The email address and name the notifications will be sent from.
    | Defaults to your application's default mail from settings.
    */
    'from' => [
        'address' => env('ERROR_NOTIFIER_FROM_ADDRESS', env('MAIL_FROM_ADDRESS', 'noreply@example.com')),
        'name'    => env('ERROR_NOTIFIER_FROM_NAME', env('MAIL_FROM_NAME', 'Error Notifier')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Email Subject Prefix
    |--------------------------------------------------------------------------
    */
    'subject_prefix' => env('ERROR_NOTIFIER_SUBJECT_PREFIX', '[ERROR]'),

    /*
    |--------------------------------------------------------------------------
    | Ignored Exceptions
    |--------------------------------------------------------------------------
    | These exception classes will NOT trigger an email notification.
    */
    'ignore' => [
        Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class,
        Illuminate\Auth\AuthenticationException::class,
        Illuminate\Auth\Access\AuthorizationException::class,
        Illuminate\Validation\ValidationException::class,
        Illuminate\Session\TokenMismatchException::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Throttle (minutes)
    |--------------------------------------------------------------------------
    | Minimum minutes between duplicate error emails for the same exception
    | class + message combination. Set to 0 to disable throttling.
    | Requires a cache driver other than 'array'.
    */
    'throttle_minutes' => (int) env('ERROR_NOTIFIER_THROTTLE', 5),

    /*
    |--------------------------------------------------------------------------
    | Include Request Input
    |--------------------------------------------------------------------------
    | Include sanitized request input in the email. Sensitive fields listed
    | in 'hidden_fields' will be masked with '***'.
    */
    'include_input' => true,

    'hidden_fields' => [
        'password',
        'password_confirmation',
        'current_password',
        'token',
        'secret',
        'credit_card',
        'card_number',
        'cvv',
    ],

];
