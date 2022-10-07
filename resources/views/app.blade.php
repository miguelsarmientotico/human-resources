<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
       
            <!-- Bootstrap css -->
        <link rel="stylesheet" href="{{ asset(mix('assets/css/bootstrap.css')) }}">
        <link rel="stylesheet" href="{{ asset(mix('assets/css/icons.css')) }}">
        <link rel="stylesheet" href="{{ asset(mix('assets/css/app.css')) }}">
        <link rel="stylesheet" href="https://unpkg.com/bootstrap-vue@latest/dist/bootstrap-vue.css"/>

        @routes
        <script src="{{ asset(mix('js/app.js')) }}" defer></script>
        <script>window.Laravel = {csrfToken: '{{ csrf_token() }}'}</script>
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=UA-208891491-1"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'UA-208891491-1');
        </script>
        <!-- <style>
            body {
                background-image: url("https://cloud.istyles.com/images/Skins/DESIGN/500/DESIGN-SS-RED.jpg");
            }
        </style> -->
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
