<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>@yield('title', 'Admin Dashboard')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .sidebar { min-height:100vh; }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">
    <!--sidebar-->
      <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar py-4">
        <div class="px-3">
          <h4 class="text-center">Restaurant Admin</h4>
          <ul class="nav flex-column">
            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a></li>
            <li class="nav-item"><a href="{{ route('categories.index') }}" class="nav-link">Categories</a></li>
            <li class="nav-item"><a href="{{ route('meals.index') }}" class="nav-link">Meals</a></li>
            <li class="nav-item mt-3">
              <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn btn-danger w-100">Logout</button>
              </form>
            </li>
          </ul>
        </div>
      </nav>

      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        @yield('content')
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
