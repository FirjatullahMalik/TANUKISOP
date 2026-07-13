<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanuki Shop - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Lacquer&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.9.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
    <header>
        <i class="bi bi-list"></i>
        <div class="logo">
            <a href="{{ route('tanuki')}}">TANUKISHOP</a></div>
        <div class="search-bar">
            <input type="text" placeholder="Cari..">
            <i class="bi bi-x"></i>
        </div>       
        <div class="login-button">
            <a href="{{ route('login')}}">MASUK</a></div>
    </header>
    
    <main>
        @yield('content') <!-- Bagian konten akan dimasukkan di sini -->
    </main>

    <footer>
        <p>© 2024 Tanuki Shop. All Rights Reserved.</p>
    </footer>
    
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>
