<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan Warga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <h2 class="text-center mb-4">Form Pengaduan & Aspirasi Warga</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="#" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama anda" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Masukkan email anda" required>
                    </div>

                    <div class="mb-3">
                        <label for="isi" class="form-label">Isi Pengaduan</label>
                        <textarea id="isi" name="isi" rows="5" class="form-control" placeholder="Tuliskan pengaduan atau aspirasi anda di sini..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Kirim Pengaduan</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
