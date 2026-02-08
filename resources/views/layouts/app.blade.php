<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portal Data Mahasiswa</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <!-- Custom Style -->
    <style>
        body {
            background: #f5f7fb;
        }

        .header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 0 0 24px 24px;
        }

        .card {
            border: none;
            border-radius: 16px;
        }

        .table thead th {
            font-size: 0.8rem;
            text-transform: uppercase;
            color: #6c757d;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .action-btn:hover {
            background: #eef1ff;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header py-4 mb-4 text-white">
        <div class="container">
            <h4 class="fw-bold mb-0">Portal Data Mahasiswa</h4>
            <small class="opacity-75">Dashboard Manajemen Data</small>
        </div>
    </div>

    <!-- Content -->
    <div class="container mb-5">
        @yield('content')
    </div>

</body>
</html>