<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Layanan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f5f2;
            padding: 30px;
            color: #555;
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #fffdfb;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h2 {
            color: #756b78;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #665d68;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            box-sizing: border-box;
            border: 1px solid #e5dce5;
            border-radius: 7px;
            background: #fff;
            color: #555;
            outline: none;
        }

        input:focus {
            border-color: #c8bce0;
            box-shadow: 0 0 5px rgba(200,188,224,0.4);
        }

        input::placeholder {
            color: #aaa;
        }

        button, .back {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #c8d9ce;
            color: #405749;
        }

        .back {
            background: #d8d1eb;
            color: #5d5278;
        }

        button:hover, .back:hover {
            opacity: 0.85;
        }

        .error {
            background: #f9e1e1;
            color: #874f4f;
            padding: 10px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Tambah Layanan Laundry</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('layanan.store') }}" method="POST">

        @csrf

        <label>Nama Layanan</label>
        <input type="text"
               name="nama_layanan"
               value="{{ old('nama_layanan') }}"
               placeholder="Masukkan nama layanan"
               required>

        <label>Harga Per Kg</label>
        <input type="number"
               name="harga_per_kg"
               value="{{ old('harga_per_kg') }}"
               placeholder="Contoh: 7000"
               min="1"
               required>

        <label>Estimasi Pengerjaan</label>
        <input type="text"
               name="estimasi"
               value="{{ old('estimasi') }}"
               placeholder="Contoh: 3-4 hari"
               required>

        <button type="submit">Simpan</button>

        <a href="{{ route('layanan.index') }}" class="back">
            Kembali
        </a>

    </form>

</div>

</body>
</html>