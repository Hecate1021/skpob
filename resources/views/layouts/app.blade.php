<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $seoTitle = trim($__env->yieldContent('title')) ?: 'SK Barangay Poblacion | Youth Council';
        $seoDescription = trim($__env->yieldContent('meta_description')) ?:
            'Official portal of the Sangguniang Kabataan of Barangay Poblacion, Lake Sebu. See youth events, register online, get your SK ID and read public documents.';
        $seoCanonical = trim($__env->yieldContent('canonical')) ?: url()->current();
        $seoImage = trim($__env->yieldContent('meta_image')) ?: asset('images/sk.png');
        $seoRobots = trim($__env->yieldContent('robots')) ?: 'index, follow';
        $seoType = trim($__env->yieldContent('og_type')) ?: 'website';
        $siteName = 'SK Barangay Poblacion';
    @endphp

    <title>{{ $seoTitle }}</title>

    <!-- Search engine tags -->
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords"
        content="SK Poblacion, Sangguniang Kabataan, Barangay Poblacion, Lake Sebu, South Cotabato, youth council, SK ID, youth events, kabataan, barangay projects">
    <meta name="author" content="{{ $siteName }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="googlebot" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <meta name="theme-color" content="#166534">

    <!-- Open Graph (Facebook, Messenger) -->
    <meta property="og:type" content="{{ $seoType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:alt" content="{{ $siteName }}">
    <meta property="og:locale" content="en_PH">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

   <!-- Website Favicon -->
<link rel="icon"
      type="image/png"
      sizes="512x512"
      href="{{ asset('images/logo.png') }}">

<link rel="apple-touch-icon"
      sizes="180x180"
      href="{{ asset('images/logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Laravel Vite for Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Structured data for the SK council -->
    <script type="application/ld+json">
        {!! \App\Support\StructuredData::toJson(\App\Support\StructuredData::organization()) !!}
    </script>

    @stack('structured_data')
    @stack('head')
</head>

<body class="font-sans text-gray-800 antialiased bg-gray-50 selection:bg-sk-yellow selection:text-sk-darkgreen">

    @yield('content')

    @stack('scripts')
</body>

</html>
