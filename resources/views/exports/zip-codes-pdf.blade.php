<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Irányítószám export</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>Irányítószám export</h1>

    @if ($search !== '')
        <p>Keresési feltétel: <strong>{{ $search }}</strong></p>
    @endif

    <p>Találatok száma: {{ $zipCodes->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>Irányítószám</th>
                <th>Város</th>
                <th>Megye</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($zipCodes as $zipCode)
                <tr>
                    <td>{{ $zipCode->zip_code }}</td>
                    <td>{{ $zipCode->city?->name ?? '-' }}</td>
                    <td>{{ $zipCode->city?->county?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nincs találat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
