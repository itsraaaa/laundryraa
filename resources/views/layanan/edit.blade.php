
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Layanan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 18px;
            box-sizing: border-box;
        }

        label {
            font-weight: bold;
        }

        button, .back {
            padding: 10px 15px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #6c757d;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Edit Layanan Laundry</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Nama Layanan</label>
        <input type="text" name="nama_layanan"
               value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
               required>

        <label>Harga Per Kg</label>
        <input type="number" name="harga_per_kg"
               value="{{ old('harga_per_kg', $layanan->harga_per_kg) }}"
               min="1" required>

        <label>Estimasi Pengerjaan</label>
        <input type="text" name="estimasi"
               value="{{ old('estimasi', $layanan->estimasi) }}"
               required>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('layanan.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>
