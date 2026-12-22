<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Sufito" name="sufito" />
    <meta content="Sufito All in One Shopping Destination" name="description" />
    <title>@yield('title', 'Home') - {{ $global_company?->name ?: 'Fashion Store' }} - All in One Shopping Destination</title>
    <link rel="icon" type="image/png" href="{{asset('images/favicon.png')}}" sizes="32x32">  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('admin/libs/owl.carousel/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/libs/owl.carousel/assets/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/reference-home.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/storefront-chrome.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/shop-home.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/skeleton.css') }}">
    @yield('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/manrope.css') }}">
</head>
<body class="bg-white text-dark">
