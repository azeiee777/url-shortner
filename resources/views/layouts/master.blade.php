<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Free URL shortener with custom links and analytics')">
    <meta name="keywords" content="@yield('meta_keywords', 'url shortener, link shortener, tinyurl, free short url')">

    <title>@yield('title', 'Tiny Urls')</title> <!-- Provide a fallback title -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .navbar-nav .nav-link {
            position: relative;
            z-index: 1000;
        }
    </style>
    <!-- Yield section for additional styles -->
    @yield('styles')
    
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2098203324258204"
     crossorigin="anonymous"></script>
     
    <script async custom-element="amp-auto-ads"
        src="https://cdn.ampproject.org/v0/amp-auto-ads-0.1.js">
    </script>
  
</head>

<body>
    <amp-auto-ads type="adsense"
        data-ad-client="ca-pub-2098203324258204">
    </amp-auto-ads>


    @include('partials.header')

    <div class="container-fluid mt-2" style="min-height: 90vh;"> <!-- Removed ml-4, it might cause horizontal scroll -->
        @yield('content')
    </div>


    @include('partials.footer')

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Yield section for additional scripts -->
    @yield('scripts')
</body>

</html>
