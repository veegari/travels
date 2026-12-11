<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Travel Platform') }} — Laravel migration</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f5f7fb; color: #172033; }
        main { max-width: 680px; margin: 24px; padding: 40px; background: white; border: 1px solid #e4e9f1; border-radius: 18px; }
        h1 { margin-top: 0; font-size: 1.8rem; }
        p { line-height: 1.65; color: #526078; }
        code { background: #f0f3f8; padding: 3px 6px; border-radius: 5px; }
    </style>
</head>
<body>
<main>
    <h1>Laravel migration foundation</h1>
    <p>The new Laravel application has booted successfully. This is an isolated migration workspace; the existing PHPTravel application remains unchanged and continues to be the reference for features and behavior.</p>
    <p>No production database migrations or data changes are performed by this page.</p>
    <p>Health check: <code>/up</code> · API health check: <code>/api/health</code></p>
</main>
</body>
</html>
