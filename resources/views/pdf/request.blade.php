<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $record->reference }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1f2937; }
        header { text-align: center; margin-bottom: 24px; }
        h1 { font-size: 19px; margin: 0 0 4px; }
        h2 { font-size: 14px; margin: 22px 0 8px; padding-bottom: 4px; border-bottom: 2px solid #e5e7eb; }
        table { width: 100%; border-collapse: collapse; }
        th { width: 170px; text-align: left; vertical-align: top; padding: 4px 12px 4px 0; }
        td { vertical-align: top; padding: 4px 0; word-wrap: break-word; }
        footer { margin-top: 36px; text-align: center; font-size: 10px; color: #4b5563; }
    </style>
</head>
<body>
    <header>
        <h1>{{ $record->type()->title() }}</h1>
        {{ config('site.place') }} · {{ config('site.name') }}
    </header>
    <table>
        <tr><th>Reference number</th><td><strong>{{ $record->reference }}</strong></td></tr>
        <tr><th>Sent</th><td>{{ $record->created_at->format('F j, Y, g:i A') }}</td></tr>
        <tr><th>Status</th><td>{{ $record->status->label() }}</td></tr>
    </table>
    @foreach ($record->summary() as $section => $rows)
        <h2>{{ $section }}</h2>
        <table>
            @foreach ($rows as $label => $value)
                <tr><th>{{ $label }}</th><td>{!! nl2br(e($value ?? 'Not given')) !!}</td></tr>
            @endforeach
        </table>
    @endforeach
    <footer>This receipt confirms that we received your request. It is not the certificate or permit itself.</footer>
</body>
</html>
