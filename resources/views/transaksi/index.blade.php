
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi Laundry</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f5f2;
            padding: 30px;
            color: #555;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: #fffdfb;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        h2 {
            color: #756b78;
        }

        .add {
            display: inline-block;
            padding: 10px 16px;
            background: #c8d9ce;
            color: #405749;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 5px;
            font-size: 14px;
        }

        .add:hover {
            background: #b5cbbd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #eee5e9;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #c9d8cc;
            color: #46594b;
        }

        .success {
            color: #66836c;
            background: #edf5ef;
            padding: 10px;
            border-radius: 7px;
        }

        .badge {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 7px;
            font-size: 12px;
        }

        .masuk {
            background: #d8d1eb;
            color: #62567e;
        }

        .diproses {
            background: #f5dfaa;
            color: #80652c;
        }

        .selesai {
            background: #c8d9ce;
            color: #405749;
        }

        select {
            padding: 8px;
            border: 1px solid #ddd2dc;
            border-radius: 7px;
            background: #fffdfb;
            color: #555;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 7px;
            background: #c8d9ce;
            color: #405749;
            cursor: pointer;
            margin-top: 5px;
        }

        button:hover {
            background: #b5cbbd;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            gap: 5px;
            align-items: flex-start;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Data Transaksi Laundry</h2>

    {{-- Tombol tambah pelanggan hanya untuk Kasir --}}
    @if(Auth::user()->role === 'kasir')
        <a href="{{ route('transaksi.create') }}" class="add">
            + Tambah Pelanggan
        </a>
    @endif

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>No. HP</th>
                <th>Layanan</th>
                <th>Berat (Kg)</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksis as $transaksi)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaksi->nama_pelanggan }}</td>
                    <td>{{ $transaksi->no_hp }}</td>
                    <td>{{ $transaksi->layanan->nama_layanan }}</td>
                    <td>{{ $transaksi->berat }}</td>
                    <td>
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    </td>

                    <td>
                        {{-- Admin dapat mengubah status --}}
                        @if(Auth::user()->role === 'admin')

                            <form action="{{ route('transaksi.updateStatus', $transaksi->id) }}"
                                  method="POST"
                                  class="status-form">

                                @csrf
                                @method('PATCH')

                                <select name="status">
                                    <option value="Masuk"
                                        {{ $transaksi->status == 'Masuk' ? 'selected' : '' }}>
                                        Masuk
                                    </option>

                                    <option value="Diproses"
                                        {{ $transaksi->status == 'Diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="Selesai"
                                        {{ $transaksi->status == 'Selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>

                                <button type="submit">Simpan Status</button>
                            </form>

                        {{-- Kasir hanya dapat melihat status --}}
                        @else

                            @if($transaksi->status == 'Masuk')
                                <span class="badge masuk">Masuk</span>
                            @elseif($transaksi->status == 'Diproses')
                                <span class="badge diproses">Diproses</span>
                            @elseif($transaksi->status == 'Selesai')
                                <span class="badge selesai">Selesai</span>
                            @endif

                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada data transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
