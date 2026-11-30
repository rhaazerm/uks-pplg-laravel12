<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        main {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
        }

        main nav {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        main nav a {
            color: #dc2626;
            text-decoration: none;
        }

        main form:not([action*="destroy"]) {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        main input,
        main select {
            border: 1px solid #ccc;
            padding: 6px 10px;
            border-radius: 4px;
            padding-right: 32px;
        }

        main button {
            background: #dc2626;
            color: #fff;
            padding: 6px 14px;
            border-radius: 4px;
        }

        main table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        main th,
        main td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        main th {
            background: #f3f4f6;
        }

        main td:last-child {
            display: flex;
            gap: 6px;
        }

        main h3 {
            margin-bottom: 12px;
        }

        main button,
        main td a {
            background: #dc2626;
            color: #fff;
            padding: 6px 14px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
        }

        main td:last-child {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        main td form {
            margin: 0;
        }

        main td:last-child form {
            margin: 0 !important;
            display: inline-flex;
        }

    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
</body>

</html>