<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login Success</title>
        <style>
            :root {
                color: #111827;
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            }

            body {
                align-items: center;
                background: #f8fafc;
                display: flex;
                justify-content: center;
                margin: 0;
                min-height: 100vh;
            }

            main {
                background: #ffffff;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
                max-width: 420px;
                padding: 32px;
                width: calc(100% - 32px);
            }

            h1 {
                font-size: 28px;
                line-height: 1.2;
                margin: 0 0 12px;
            }

            p {
                color: #4b5563;
                font-size: 16px;
                line-height: 1.6;
                margin: 0;
            }
        </style>
    </head>
    <body>
        <main>
            <h1>You are logged in.</h1>
            <p>Welcome, {{ auth()->user()->name }}. Your Sanctum session is active.</p>
        </main>
    </body>
</html>
