<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'QR Code' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            background: #f5eefa; color: #1f1a24; min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 1.25rem;
        }
        .card {
            background: #fff; border: 1px solid #e9e3ee; border-radius: 16px;
            box-shadow: 0 8px 30px rgba(102, 46, 143, .12);
            max-width: 420px; width: 100%; padding: 2.5rem 2rem; text-align: center;
        }
        .icon {
            width: 72px; height: 72px; margin: 0 auto 1.25rem; border-radius: 50%;
            background: #fef3f2; color: #b42318; display: flex; align-items: center; justify-content: center;
        }
        h1 { font-size: 1.4rem; font-weight: 700; margin-bottom: .6rem; }
        p { color: #6f6878; line-height: 1.55; font-size: .95rem; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon" aria-hidden="true">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <h1>{{ $title ?? 'QR Code Unavailable' }}</h1>
        <p>{{ $message ?? 'This QR code is no longer available.' }}</p>
    </div>
</body>
</html>
