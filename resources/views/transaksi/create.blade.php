<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>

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

        input, select {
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

        input:focus, select:focus {
            border-color: #c8bce0;
            box-shadow: 0 0 5px rgba(200,188,224,0.4);
        }

        input::placeholder {
            color: #aaa;
        }

        button, a {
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

        a {
            background: #d8d1eb;
            color: #5d5278;
        }

        button:hover, a:hover {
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

    <h2>Tambah Transaksi Laundry</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <label>Nama Pelanggan</label>
        <input type="text"
               name="nama_pelanggan"
               value="{{ old('nama_pelanggan') }}"
               placeholder="Masukkan nama pelanggan"
               required>

        <label>Nomor HP</label>
        <input type="text"
               name="no_hp"
               value="{{ old('no_hp') }}"
               placeholder="Masukkan nomor HP"
               required>

        <label>Pilih Layanan</label>
        <select name="layanan_id" required>
            <option value="">-- Pilih Layanan --</option>

            @foreach($layanans as $layanan)
                <option value="{{ $layanan->id }}"
                    {{ old('layanan_id') == $layanan->id ? 'selected' : '' }}>
                    {{ $layanan->nama_layanan }} -
                    Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }}/kg
                </option>
            @endforeach
        </select>

        <label>Berat Laundry (Kg)</label>
        <input type="number"
               name="berat"
               value="{{ old('berat') }}"
               placeholder="Contoh: 2.5"
               min="0.1"
               step="0.1"
               required>

        <button type="submit">Simpan Transaksi</button>

        <a href="{{ route('transaksi.index') }}">Kembali</a>
    </form>

</div>

</body>
</html>