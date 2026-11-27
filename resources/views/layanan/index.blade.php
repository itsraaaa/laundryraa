<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan Laundry</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f5f2;
            margin: 0;
            padding: 30px;
            color: #555;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: #fffdfb;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h2 {
            color: #756b78;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            background: #c8d9ce;
            color: #405749;
            text-decoration: none;
            border-radius: 7px;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #eee5e9;
            text-align: left;
        }

        th {
            background: #c9d8cc;
            color: #46594b;
        }

        .edit {
            background: #d8d1eb;
            color: #5d5278;
        }

        .delete {
            background: #f2caca;
            color: #874f4f;
        }

        .success {
            color: #66836c;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Data Layanan Laundry</h2>

    <a href="{{ route('layanan.create') }}" class="btn">
        + Tambah Layanan
    </a>

    @if(session('success'))
        <p class="success">
            {{ session('success') }}
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Harga / Kg</th>
                <th>Estimasi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($layanans as $layanan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $layanan->nama_layanan }}</td>
                    <td>Rp{{ number_format($layanan->harga_per_kg, 0, ',', '.') }}</td>
                    <td>{{ $layanan->estimasi }}</td>

                    <td>
                        <div class="actions">

                            <a href="{{ route('layanan.edit', $layanan->id) }}"
                               class="btn edit">
                                Edit
                            </a>

                            <form action="{{ route('layanan.destroy', $layanan->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn delete">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">
                        Belum ada data layanan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>