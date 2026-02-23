<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Megyék export</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>Megyék export</h1>

    @if ($search !== '')
        <p>Keresési feltétel: <strong>{{ $search }}</strong></p>
    @endif

    <p>Találatok száma: {{ $counties->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>Megye</th>
                <th>Városok száma</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($counties as $county)
                <tr>
                    <td>{{ $county->name }}</td>
                    <td>{{ $county->cities_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Nincs találat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
