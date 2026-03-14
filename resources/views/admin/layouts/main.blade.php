<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Админка блога')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            padding-top: 20px;
        }
        .sidebar .nav-link {
            color: #fff;
            padding: 10px 20px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
        }
        .sidebar .nav-link.active {
            background-color: #007bff;
            color: white !important;
            font-weight: 600;
        }
        .content-header {
            background-color: #f8f9fa;
            padding: 20px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .stats-card {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky pt-3">
                <h4 class="text-white text-center mb-4">
                    <i class="fas fa-cogs"></i> Админка
                </h4>

                @php
                    $currentPath = request()->path();
                    $isAdmin = $currentPath === 'admin';
                    $isCategory = str_contains($currentPath, 'category');
                    $isTag = request()->routeIs('admin.tag.*') || str_contains($currentPath, 'tag');
                    $isPost = request()->routeIs('admin.Post.*') || str_contains($currentPath, 'Post');
                @endphp

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ $isAdmin ? 'active' : '' }}" href="{{ route('admin') }}">
                            <i class="fas fa-tachometer-alt me-2"></i> Главная
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $isPost ? 'active' : '' }}" href="{{route('admin.Post.index')}}">
                            <i class="fas fa-newspaper me-2"></i> Посты
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $isCategory ? 'active' : '' }}" href="{{ route('admin.category.index') }}">
                            <i class="fas fa-tags me-2"></i> Категории
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $isTag ? 'active' : '' }}" href="{{ route('admin.tag.index') }}">
                            <i class="fas fa-hashtag me-2"></i> Теги
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.User.index') ? 'active' : '' }}"
                           href="{{ route('admin.User.index') }}">
                            <i class="fas fa-users"></i>
                            <span>Пользователи</span>
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-warning" href="{{ url('/') }}">
                            <i class="fas fa-external-link-alt me-2"></i> На сайт
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Top navbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <div class="container-fluid">
                    <div class="navbar-nav ms-auto">
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> Администратор
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Профиль</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><form action="{{route('logout')}}" method="post">
                                        @csrf
                                        <input  class="dropdown-item text-danger"  type="submit" value="Выйти">
                                    </form >
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">@yield('page_title', 'Главная')</h1>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="container-fluid">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')
@stack('scripts')

</body>
</html>
