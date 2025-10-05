<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <h2 class="text-center mb-4">Hubungi Kami</h2>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Form Kontak</h5>
                        <form action="#" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" id="nama" name="nama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="pesan" class="form-label">Pesan</label>
                                <textarea id="pesan" name="pesan" rows="4" class="form-control" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Kirim Pesan</button>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Kontak</h5>
                        <p><strong>Alamat:</strong> Jl. Merdeka No.45, Pekanbaru</p>
                        <p><strong>Email:</strong> pengaduan@marbundog.test</p>
                        <p><strong>Telepon:</strong> 0812-3456-7890</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
