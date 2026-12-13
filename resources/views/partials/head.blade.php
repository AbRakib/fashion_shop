<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Sufito" name="sufito" />
    <meta content="Sufito All in One Shopping Destination" name="description" />
    <title>Sufito - All in One Shopping Destination</title>
    <link rel="icon" type="image/png" href="{{asset('images/favicon.png')}}" sizes="32x32">  
    <!-- Facebook Pixel Code -->
    <script>
        !function(f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function() {
                n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
            };
            if (!f._fbq) f._fbq = n;
            n.push = n;
            n.loaded = !0;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = !0;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s);
        }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '966001129452030');
        fbq('track', 'PageView');
    </script>
    <!-- End Facebook Pixel Code -->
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
    <noscript>
        <img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=966001129452030&ev=PageView&noscript=1" />
    </noscript>
