@extends('layouts.app')

@section('title', 'Transaksi')

@section('page-title', 'Riwayat Peminjaman')

@section('content')

<div style="display: flex; flex-direction: column; gap: 20px;">

    <!-- Bagian Atas: Tombol Tambah -->
    <div style="display: flex; justify-content: flex-end;">
        <a href="#" style="
            background: var(--red-main);
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        ">
            + Pinjam Buku Baru
        </a>
    </div>

    <!-- Container Tabel -->
    <div style="
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
    ">
        <table style="width: 100%; border-collapse: collapse; font-size: 15px;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6; text-align: left;">
                    <th style="padding: 15px; color: #444; width: 60px;">No</th>
                    <th style="padding: 15px; color: #444;">Nama Peminjam</th>
                    <th style="padding: 15px; color: #444;">Judul Buku</th>
                    <th style="padding: 15px; color: #444; width: 150px; text-align: center;">Status</th>
                </tr>
            </thead>

            <tbody>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;">1</td>
                    <td style="padding: 15px; font-weight: 500;">John Doe</td>
                    <td style="padding: 15px;">Laravel Dasar</td>
                    <td style="padding: 15px; text-align: center;">
                        <span style="
                            padding: 5px 12px;
                            border-radius: 50px;
                            font-size: 12px;
                            font-weight: 700;
                            background: #fff9db; /* Kuning lembut */
                            color: #f59f00;      /* Oranye tua */
                            border: 1px solid #ffe066;
                        ">
                            Dipinjam
                        </span>
                    </td>
                </tr>

                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;">2</td>
                    <td style="padding: 15px; font-weight: 500;">Jane Smith</td>
                    <td style="padding: 15px;">Membangun Website</td>
                    <td style="padding: 15px; text-align: center;">
                        <span style="
                            padding: 5px 12px;
                            border-radius: 50px;
                            font-size: 12px;
                            font-weight: 700;
                            background: #ebfbee; /* Hijau lembut */
                            color: #2b8a3e;      /* Hijau tua */
                            border: 1px solid #b2f2bb;
                        ">
                            Kembali
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

@endsection
