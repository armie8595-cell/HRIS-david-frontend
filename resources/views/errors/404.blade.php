<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 – Page Not Found | i360 HCM</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center;
               background: #F5F7FA; font-family: 'Sora', sans-serif; }
        .container { text-align: center; max-width: 480px; padding: 40px 20px; }
        .code { font-size: 120px; font-weight: 700; color: #0D1B2A; line-height: 1; opacity: .08; }
        .icon { width: 80px; height: 80px; background: linear-gradient(135deg,#F4A900,#0D1B2A);
                border-radius: 50%; display: flex; align-items: center; justify-content: center;
                margin: -60px auto 24px; box-shadow: 0 8px 24px rgba(244,169,0,.3); }
        .icon svg { width: 36px; height: 36px; fill: white; }
        h1 { font-size: 28px; font-weight: 700; color: #0D1B2A; margin-bottom: 12px; }
        p { color: #6B7280; margin-bottom: 32px; line-height: 1.6; }
        .btn { display: inline-block; padding: 12px 28px; background: #1565C0;
               color: white; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background .2s; }
        .btn:hover { background: #0D1B2A; color: white; }
        .btn-outline { background: transparent; color: #1565C0; border: 2px solid #1565C0; margin-left: 12px; }
        .btn-outline:hover { background: #1565C0; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="code">404</div>
        <div class="icon">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
        </div>
        <h1>Page Not Found</h1>
        <p>The page you're looking for doesn't exist or has been moved. Please check the URL or navigate back to the dashboard.</p>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}" class="btn">Go Back</a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline">Dashboard</a>
    </div>
</body>
</html>
