<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tiny Urls')</title> <!-- Provide a fallback title -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Yield section for additional styles -->
    @yield('styles')
    <!--<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2567861958863389"-->
    <!--    crossorigin="anonymous"></script>-->
</head>

<body>

    @include('partials.header')

    <div class="container-fluid mt-2" style="min-height: 90vh;"> <!-- Removed ml-4, it might cause horizontal scroll -->
        @yield('content')
    </div>

    <!-- Google Ads - Only include once -->
    <!--<br>-->
    <!--<ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-2567861958863389" data-ad-slot="6564810908"-->
    <!--    data-ad-format="auto" data-full-width-responsive="true"></ins>-->
    <!--<script>-->
    <!--    (adsbygoogle = window.adsbygoogle || []).push({});-->
    <!--</script>-->

    @include('partials.footer')

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Yield section for additional scripts -->
    @yield('scripts')
</body>

</html>
