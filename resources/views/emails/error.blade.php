<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error Notification</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f1f5f9; color: #1e293b; }
        .wrapper { max-width: 760px; margin: 32px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .header { background: #dc2626; padding: 28px 32px; }
        .header h1 { color: #fff; font-size: 22px; font-weight: 700; letter-spacing: -.3px; }
        .header p { color: #fecaca; font-size: 13px; margin-top: 4px; }
        .body { padding: 32px; }
        .section { margin-bottom: 28px; }
        .section-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-bottom: 12px; }
        .card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px 20px; }
        .card-row { display: flex; gap: 8px; padding: 6px 0; border-bottom: 1px solid #e2e8f0; font-size: 13px; }
        .card-row:last-child { border-bottom: none; }
        .card-label { color: #64748b; font-weight: 600; min-width: 130px; flex-shrink: 0; }
        .card-value { color: #1e293b; word-break: break-all; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; }
        .badge-red { background: #fee2e2; color: #dc2626; }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-green { background: #dcfce7; color: #16a34a; }
        .trace { background: #0f172a; color: #94a3b8; font-family: 'Courier New', Courier, monospace; font-size: 12px; line-height: 1.7; padding: 20px; border-radius: 6px; overflow-x: auto; white-space: pre-wrap; word-break: break-all; }
        .trace .trace-line { color: #cbd5e1; }
        .trace .trace-highlight { color: #f87171; font-weight: bold; }
        .input-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .input-table th { background: #f1f5f9; color: #64748b; font-weight: 600; text-align: left; padding: 8px 12px; }
        .input-table td { padding: 8px 12px; border-bottom: 1px solid #e2e8f0; color: #1e293b; word-break: break-all; }
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 16px 32px; text-align: center; font-size: 12px; color: #94a3b8; }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- Header --}}
    <div class="header">
        <h1>⚠ Exception Caught</h1>
        <p>{{ $context['app_name'] }} &bull; {{ $context['environment'] }} &bull; {{ $context['occurred_at'] }}</p>
    </div>

    <div class="body">

        {{-- Exception Details --}}
        <div class="section">
            <div class="section-title">Exception</div>
            <div class="card">
                <div class="card-row">
                    <span class="card-label">Class</span>
                    <span class="card-value"><span class="badge badge-red">{{ get_class($exception) }}</span></span>
                </div>
                <div class="card-row">
                    <span class="card-label">Message</span>
                    <span class="card-value">{{ $exception->getMessage() ?: '(no message)' }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">File</span>
                    <span class="card-value">{{ $exception->getFile() }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">Line</span>
                    <span class="card-value"><span class="badge badge-blue">{{ $exception->getLine() }}</span></span>
                </div>
                <div class="card-row">
                    <span class="card-label">Code</span>
                    <span class="card-value">{{ $exception->getCode() }}</span>
                </div>
            </div>
        </div>

        {{-- Application Context --}}
        <div class="section">
            <div class="section-title">Application</div>
            <div class="card">
                <div class="card-row">
                    <span class="card-label">Environment</span>
                    <span class="card-value"><span class="badge badge-green">{{ $context['environment'] }}</span></span>
                </div>
                <div class="card-row">
                    <span class="card-label">App URL</span>
                    <span class="card-value">{{ $context['app_url'] }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">Running In</span>
                    <span class="card-value">{{ $context['running_in'] }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">PHP Version</span>
                    <span class="card-value">{{ $context['php_version'] }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">Occurred At</span>
                    <span class="card-value">{{ $context['occurred_at'] }}</span>
                </div>
            </div>
        </div>

        {{-- Request Info --}}
        @if($context['request'])
        <div class="section">
            <div class="section-title">Request</div>
            <div class="card">
                <div class="card-row">
                    <span class="card-label">URL</span>
                    <span class="card-value">{{ $context['request']['url'] }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">Method</span>
                    <span class="card-value"><span class="badge badge-blue">{{ $context['request']['method'] }}</span></span>
                </div>
                <div class="card-row">
                    <span class="card-label">IP Address</span>
                    <span class="card-value">{{ $context['request']['ip'] }}</span>
                </div>
                <div class="card-row">
                    <span class="card-label">User Agent</span>
                    <span class="card-value">{{ $context['request']['headers']['user-agent'] ?? 'N/A' }}</span>
                </div>
                @if($context['request']['headers']['referer'])
                <div class="card-row">
                    <span class="card-label">Referer</span>
                    <span class="card-value">{{ $context['request']['headers']['referer'] }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Authenticated User --}}
        @if($context['user'])
        <div class="section">
            <div class="section-title">Authenticated User</div>
            <div class="card">
                <div class="card-row">
                    <span class="card-label">ID</span>
                    <span class="card-value">{{ $context['user']['id'] }}</span>
                </div>
                @if($context['user']['name'])
                <div class="card-row">
                    <span class="card-label">Name</span>
                    <span class="card-value">{{ $context['user']['name'] }}</span>
                </div>
                @endif
                @if($context['user']['email'])
                <div class="card-row">
                    <span class="card-label">Email</span>
                    <span class="card-value">{{ $context['user']['email'] }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Request Input --}}
        @if($context['request'] && !empty($context['request']['input']))
        <div class="section">
            <div class="section-title">Request Input</div>
            <div class="card" style="padding: 0; overflow: hidden;">
                <table class="input-table">
                    <thead>
                        <tr>
                            <th>Key</th>
                            <th>Value</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($context['request']['input'] as $key => $value)
                        <tr>
                            <td><strong>{{ $key }}</strong></td>
                            <td>{{ is_array($value) ? json_encode($value) : $value }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        {{-- Stack Trace --}}
        <div class="section">
            <div class="section-title">Stack Trace</div>
            <div class="trace">{{ $exception->getTraceAsString() }}</div>
        </div>

    </div>

    <div class="footer">
        Sent by <strong>saif/laravel-error-notifier</strong> &bull; {{ $context['app_name'] }} &bull; {{ $context['app_url'] }}
    </div>

</div>
</body>
</html>
