<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'UKK Peminjaman')</title>
  <link rel="stylesheet" href="{{ asset('template/dist/assets/extensions/@fortawesome/fontawesome-free/css/all.min.css') }}" />
  
  @stack('styles')
  
  <link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/app.css') }}" />
  <link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/app-dark.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
</head>

<body>
  <div class="app">
    @include('layouts.sidebar')
    <div id="main">
      <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
          <i class="bi bi-justify fs-3"></i>
        </a>
      </header>

      @yield('topbar')

      <div class="page-heading">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
      </div>

      <div class="page-content">
          @yield('content')
      </div>

      <footer>
        <div class="footer clearfix mb-0 text-muted">
          <div class="float-start">
            <p>&copy; UKK Peminjaman Alat</p>
          </div>
        </div>
      </footer>
    </div>
  </div>

  <script src="{{ asset('template/dist/assets/static/js/components/dark.js') }}"></script>
  <script src="{{ asset('template/dist/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('template/dist/assets/compiled/js/app.js') }}"></script>
  
  @stack('scripts')
</body>
</html>
