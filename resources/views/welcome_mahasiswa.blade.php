<!DOCTYPE html>
<html>
<head>
    <title>Modul 1 Laravel 12 - STMIK IKMI</title>
    <style>
        /* CSS Sederhana untuk mempercantik tampilan */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background-color: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 800px;
            width: 100%;
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #667eea;
        }
        
        h1 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 2.5em;
        }
        
        .highlight {
            color: #764ba2;
            font-weight: bold;
        }
        
        .welcome-text {
            font-size: 1.2em;
            color: #666;
            line-height: 1.6;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            border-left: 5px solid #667eea;
        }
        
        .card h2 {
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card h2 i {
            color: #667eea;
        }
        
        .matkul-list {
            list-style-type: none;
        }
        
        .matkul-list li {
            padding: 12px 15px;
            margin-bottom: 10px;
            background: white;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        
        .matkul-list li:hover {
            transform: translateX(5px);
            background: #f0f2ff;
        }
        
        .matkul-kode {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: bold;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #888;
            font-size: 0.9em;
        }
        
        .ai-note {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
            font-style: italic;
            color: #1976d2;
        }
    </style>
    <!-- Font Awesome untuk icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Selamat Datang, <span class="highlight">{{ $nama }}</span>!</h1>
            <div class="welcome-text">
                <p>Ini adalah halaman pertama saya di Laravel 12 dengan bantuan AI.</p>
                <p>Modul 1: Instalasi dan Pengenalan Struktur Laravel 12</p>
            </div>
        </div>
        
        <!-- Data Mata Kuliah dari Controller -->
        <div class="card">
            <h2><i class="fas fa-book-open"></i> Daftar Mata Kuliah Semester Ini</h2>
            <ul class="matkul-list">
                @foreach($mataKuliah as $matkul)
                <li>
                    <span>{{ $matkul['nama'] }}</span>
                    <span class="matkul-kode">{{ $matkul['kode'] }}</span>
                </li>
                @endforeach
            </ul>
        </div>
        
        <!-- Informasi Tambahan -->
        <div class="card">
            <h2><i class="fas fa-code"></i> Teknologi yang Digunakan</h2>
            <ul class="matkul-list">
                <li>Laravel 12 <span class="matkul-kode">PHP Framework</span></li>
                <li>Blade Templating <span class="matkul-kode">View Engine</span></li>
                <li>DeepSeek AI <span class="matkul-kode">Learning Assistant</span></li>
                <li>VS Code <span class="matkul-kode">Editor</span></li>
            </ul>
        </div>
        
        <div class="ai-note">
            <i class="fas fa-robot"></i> Catatan: Halaman ini dikembangkan dengan bantuan DeepSeek 
            untuk pembelajaran konsep passing data Controller → View di Laravel 12
        </div>
        
        <div class="footer">
            <p>© 2024 Praktikum Web Lanjut - STMIK IKMI</p>
            <p>Dibuat dengan ❤️ menggunakan Laravel</p>
        </div>
    </div>
</body>
</html>