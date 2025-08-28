<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <style>
        :root {
            --font-sans: 'Figtree', sans-serif;
            --color-primary: #6366f1;
            --color-secondary: #4f46e5;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-sans);
            line-height: 1.5;
            background-color: #f9fafb;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            text-align: center;
        }

        h1 {
            font-size: 3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--color-primary);
        }

        p {
            font-size: 1.25rem;
            color: #4b5563;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Laravel</h1>
        <p>Welcome to your Laravel application!</p>
    </div>
</body>

</html>
