<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda - Pengaduan & Aspirasi Masyarakat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* ===== STYLE GLOBAL ===== */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }

    /* ===== HERO SECTION ===== */
    .hero-section {
      background: linear-gradient(180deg, #ffffff, #e9f5ff);
      padding: 60px 20px;
      border-radius: 20px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }

    .hero-section .title {
      font-size: 2.2rem;
      color: #003366;
      font-weight: 700;
    }

    .hero-section .subtitle {
      font-size: 1.1rem;
      color: #555;
      max-width: 600px;
      margin: 0 auto;
    }

    /* ===== CARD FITUR ===== */
    .feature-card {
      border: none;
      border-radius: 15px;
      transition: transform 0.3s, box-shadow 0.3s;
      background: white;
    }

    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .feature-card h5 {
      color: #007bff;
      font-weight: 600;
    }

    /* ===== BUTTON ===== */
    .btn-primary {
      background-color: #007bff;
      border: none;
      border-radius: 10px;
      padding: 10px 25px;
      font-weight: 500;
      transition: background 0.3s, transform 0.2s;
    }

    .btn-primary:hover {
      background-color: #0056b3;
      transform: translateY(-2px);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .hero-section .title {
        font-size: 1.7rem;
      }
      .hero-section .subtitle {
        font-size: 1rem;
      }
      .feature-card {
        text-align: center;
      }
    }

    /* ===== FOOTER ===== */
    footer {
      background-color: #002b5c;
      color: white;
      padding: 20px;
      margin-top: 60px;
      text-align: center;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <div class="container mt-5">
    <div class="text-center hero-section">
      <h1 class="fw-bold title">Selamat Datang di Website Pengaduan & Aspirasi Masyarakat</h1>
      <p class="subtitle mt-3">Sampaikan keluhan, saran, dan aspirasi Anda untuk membantu kemajuan desa kita bersama.</p>
      <a href="{{ route('pengaduan') }}" class="btn btn-primary btn-lg mt-4">Kirim Pengaduan Sekarang</a>
    </div>

    <div class="row mt-5">
      <div class="col-md-4 mb-4">
        <div class="card feature-card shadow-sm p-4">
          <h5>⚡ Cepat & Mudah</h5>
          <p class="mt-2">Anda bisa mengirimkan aspirasi hanya dengan mengisi form online, tanpa harus datang ke kantor desa.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card feature-card shadow-sm p-4">
          <h5>🔍 Transparan</h5>
          <p class="mt-2">Setiap pengaduan akan diproses secara terbuka dan disampaikan kepada pihak yang berwenang.</p>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card feature-card shadow-sm p-4">
          <h5>💡 Berorientasi Solusi</h5>
          <p class="mt-2">Kami berkomitmen menindaklanjuti setiap masukan dengan langkah nyata untuk masyarakat.</p>
        </div>
      </div>
    </div>
  </div>

  <footer>
    <p>© 2025 Bina Desa — Pengaduan & Aspirasi Masyarakat</p>
  </footer>

</body>
</html>
