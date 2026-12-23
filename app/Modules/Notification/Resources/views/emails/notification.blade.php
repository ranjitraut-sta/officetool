<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 6px 6px 0 0;
        }

        .content {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 0 0 6px 6px;
        }

        .details {
            background: white;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #2563eb;
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>{{ $title }}</h1>
        </div>
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            <p>{{ $body }}</p>
            @if (!empty($data['action_by_name']))
                <p><strong>Action By:</strong> {{ $data['action_by_name'] }}</p>
            @endif
            <div class="details">
                @foreach ($data as $key => $value)
                    @if (!in_array($key, ['action_by_name', 'action']))
                        <p><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}</p>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="footer">
            {{ config('app.name', 'Office System') }} Team
        </div>
    </div>
</body>

</html>
