<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>@yield('title', 'EduFun')</title>

  <link rel="stylesheet" href="{{ asset('bootstrap5.3/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="../../css/index.css">

  <script src="{{ asset('bootstrap5.3/js/bootstrap.bundle.min.js') }}" defer></script>
</head>
<body>
  <div class=" " style="min-height: 100vh; justify-content: space-between; display: flex; flex-direction: column;">
    @include('components.navbar')

    <main class="container" style="min-height: 80vh;">
      @yield('content')
    </main>

    @include('components.footer')

    @yield('scripts')
  </div>
</body>
</html>