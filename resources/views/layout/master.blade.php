<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- MENU -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">Dashboard</a>

        <div>
            <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">
                Sản phẩm
            </a>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">

    <!-- THÔNG BÁO -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- NỘI DUNG -->
    @yield('content')

</div>

</body>
</html>