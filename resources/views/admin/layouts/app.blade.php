<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Get started with a free and open source Tailwind CSS dashboard featuring a sidebar layout, advanced charts, and hundreds of components based on Flowbite">
<meta name="author" content="Themesberg">
<meta name="generator" content="Hugo 0.143.0">

<title>Admin</title>

<link rel="canonical" href="https://themesberg.com/product/tailwind-css/dashboard-windster">
@vite('resources/css/app.css')


<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
{{-- <link rel="stylesheet" href="https://themewagon.github.io/windster/app.css"> --}}
<link rel="apple-touch-icon" sizes="180x180" href="https://themewagon.github.io/windster/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="https://themewagon.github.io/windster/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="https://themewagon.github.io/windster/favicon-16x16.png">
<link rel="icon" type="image/png" href="https://themewagon.github.io/windster/favicon.ico">
<link rel="manifest" href="https://themewagon.github.io/windster/site.webmanifest">
<link rel="mask-icon" href="https://themewagon.github.io/windster/safari-pinned-tab.svg" color="#5bbad5">
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-141734189-6"></script>
<script src="https://unpkg.com/flowbite@1.6.5/dist/flowbite.min.js"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-141734189-6');
</script>


<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
  new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
  j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
  'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
  })(window,document,'script','dataLayer','GTM-THQTXJ7');</script>
  

  </head>
  <body class="bg-gray-50">
      
      <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-THQTXJ7"
      height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

      @include('admin.layouts.nav')
      <div class="flex overflow-hidden bg-white pt-16">
         @include('admin.layouts.sidebar')
         <div class="bg-gray-900 opacity-50 hidden fixed inset-0 z-10" id="sidebarBackdrop"></div>
         <div id="main-content" class="h-full w-full bg-gray-50 relative overflow-y-auto lg:ml-64">
            <main>
               @yield('content')
            </main>
         </div>
      </div>

      <script async defer src="https://buttons.github.io/buttons.js"></script>
      <script src="https://themewagon.github.io/windster/app.bundle.js"></script>
      <script src="https://unpkg.com/flowbite@1.6.5/dist/flowbite.min.js"></script>
      @stack('scripts')
  </body>
</html>