<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Session Mahasiswa - Modul 11</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background-color: #f8f9fa; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 420px; overflow: hidden; }
        .card-header { background-color: #198754; color: #fff; padding: 16px 20px; font-size: 18px; font-weight: 600; }
        .card-body { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #dee2e6; padding: 10px 12px; text-align: left; }
        th { background-color: #f8f9fa; width: 35%; color: #333; }
        .btn-back { display: block; text-align: center; padding: 10px; background-color: #6c757d; color: #fff; text-decoration: none; border-radius: 6px; font-size: 15px; font-weight: 500; }
        .btn-back:hover { background-color: #5c636a; }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">Data Mahasiswa dari Session</div>
        <div class="card-body">
            <table>
                <tr>
                    <th>Nama</th>
                    <td>{{ $nama }}</td>
                </tr>
                <tr>
                    <th>NIM</th>
                    <td>{{ $nim }}</td>
                </tr>
            </table>
            <a href="/" class="btn-back">Kembali ke Form</a>
        </div>
    </div>
</body>
</html>
