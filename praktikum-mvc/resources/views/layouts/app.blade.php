<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        nav {
            background: #333;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        .container {
            background: white;
            padding: 20px;
            margin-top: 20px;
        }

        h2 {
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>

    <nav>
        <a href="/inner">Inner Join</a>
        <a href="/left">Left Join</a>
        <a href="/relasi">Relasi Eloquent</a>
        <a href="/aktif">Anggota Aktif</a>
        <a href="/jumlah">Jumlah Pinjam</a>
    </nav>

    <div class="container">
        <h2>@yield('judul')</h2>

        @yield('isi')
    </div>

</body>
</html>
