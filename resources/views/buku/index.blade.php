@extends('layouts.app')

@section('title', 'Data Buku')

@section('page-title', 'Manajemen Data Buku')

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
            transition: 0.3s;
        ">
            + Tambah Koleksi Buku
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
                    <th style="padding: 15px; color: #444; width: 80px;">No</th>
                    <th style="padding: 15px; color: #444;">Judul Buku</th>
                    <th style="padding: 15px; color: #444; width: 200px; text-align: center;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <!-- Contoh Data 1 -->
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;">1</td>
                    <td style="padding: 15px; font-weight: 500;">Belajar Laravel untuk Pemula</td>
                    <td style="padding: 15px; text-align: center;">
                        <a href="#" style="
                            background: #fff3f3; 
                            color: var(--red-main); 
                            padding: 6px 12px; 
                            border-radius: 6px; 
                            text-decoration: none; 
                            font-size: 13px; 
                            font-weight: 600;
                            border: 1px solid var(--red-main);
                        ">Edit</a>
                        
                        <a href="#" style="
                            background: var(--red-main); 
                            color: #fff; 
                            padding: 6px 12px; 
                            border-radius: 6px; 
                            text-decoration: none; 
                            font-size: 13px; 
                            font-weight: 600;
                            margin-left: 5px;
                        ">Hapus</a>
                    </td>
                </tr>

                <!-- Contoh Data 2 -->
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;">2</td>
                    <td style="padding: 15px; font-weight: 500;">Membangun Website Estetik</td>
                    <td style="padding: 15px; text-align: center;">
                        <a href="#" style="background: #fff3f3; color: var(--red-main); padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; border: 1px solid var(--red-main);">Edit</a>
                        <a href="#" style="background: var(--red-main); color: #fff; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; margin-left: 5px;">Hapus</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pesan info kecil (Opsional) -->
    <p style="font-size: 13px; color: #777;">* Menampilkan total 2 data buku saat ini.</p>

</div>

@endsection
