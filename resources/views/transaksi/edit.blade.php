
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>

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

        label {
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 18px;
            box-sizing: border-box;
        }

        button, a {
            padding: 10px 15px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        a {
            background: #6c757d;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Edit Transaksi Laundry</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Pelanggan</label>
        <input type="text" name="nama_pelanggan"
               value="{{ old('nama_pelanggan', $transaksi->nama_pelanggan) }}" required>

        <label>Nomor HP</label>
        <input type="text" name="no_hp"
               value="{{ old('no_hp', $transaksi->no_hp) }}" required>

        <label>Pilih Layanan</label>
        <select name="layanan_id" required>
            @foreach($layanans as $layanan)
                <option value="{{ $layanan->id }}"
                    {{ old('layanan_id', $transaksi->layanan_id) == $layanan->id ? 'selected' : '' }}>
                    {{ $layanan->nama_layanan }} -
                    Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }}/kg
                </option>
            @endforeach
        </select>

        <label>Berat Laundry (Kg)</label>
        <input type="number" name="berat"
               value="{{ old('berat', $transaksi->berat) }}"
               min="0.1" step="0.1" required>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('transaksi.index') }}">Kembali</a>
    </form>

</div>

</body>
</html>
