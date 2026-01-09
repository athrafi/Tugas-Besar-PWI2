<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Voxify</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #000000 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }
        .hero-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 50px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            max-width: 600px;
            width: 100%;
            animation: fadeIn 1.5s ease;
        }
        .logo-icon {
            font-size: 80px;
            margin-bottom: 20px;
            color: #4dabf7;
            animation: float 3s ease-in-out infinite;
        }
        h1 { font-weight: 800; letter-spacing: 2px; margin-bottom: 10px; }
        p { color: #d0d0d0; font-size: 1.1rem; margin-bottom: 40px; }
        
        .btn-start {
            background: #fff;
            color: #0d6efd;
            font-weight: bold;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
        }
        .btn-start:hover {
            background: #4dabf7;
            color: white;
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(77, 171, 247, 0.6);
        }

        /* Animasi */
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-15px); } 100% { transform: translateY(0px); } }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="hero-card">
            <div class="logo-icon">
                <i class="fa-solid fa-wave-square"></i>
            </div>
            
            <h1>VOXIFY</h1>
            <p>Platform Otomatisasi Audio & Text-to-Speech Tercanggih.<br>Kelola proyek audio Anda dengan mudah dan cepat.</p>
            
            <a href="{{ url('/dashboard') }}" class="btn-start">
                MASUK DASHBOARD <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>

            <div class="mt-4 text-white-50">
                <small>&copy; 2026 Voxify Project. All Rights Reserved.</small>
            </div>
        </div>
    </div>

</body>
</html>