@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard Utama')

@section('content')
<div style="display: flex; flex-direction: column; gap: 20px;">

    <!-- Kotak Sambutan Sederhana -->
    <div style="background: #e63946; padding: 25px; border-radius: 10px; color: white;">
        <h2 style="margin-bottom: 5px;">Selamat Datang!</h2>
        <p>Gunakan menu di samping untuk mengelola data perpustakaan.</p>
    </div>

    <!-- Baris Kartu Informasi -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
        
        <!-- Kartu 1 -->
        <div style="background: white; padding: 20px; border: 1px solid #ddd; border-radius: 8px; text-align: center;">
            <p style="color: #666; margin-bottom: 5px; font-size: 14px;">Total Buku</p>
            <h2 style="color: #e63946;">1.240</h2>
        </div>

        <!-- Kartu 2 -->
        <div style="background: white; padding: 20px; border: 1px solid #ddd; border-radius: 8px; text-align: center;">
            <p style="color: #666; margin-bottom: 5px; font-size: 14px;">Total Anggota</p>
            <h2 style="color: #e63946;">850</h2>
        </div>

        <!-- Kartu 3 -->
        <div style="background: white; padding: 20px; border: 1px solid #ddd; border-radius: 8px; text-align: center;">
            <p style="color: #666; margin-bottom: 5px; font-size: 14px;">Transaksi</p>
            <h2 style="color: #e63946;">42</h2>
        </div>

    </div>

    <!-- Kotak Pengumuman Sederhana -->
    <div style="background: #fff; padding: 15px; border-left: 5px solid #e63946; border-top: 1px solid #ddd; border-right: 1px solid #ddd; border-bottom: 1px solid #ddd;">
        <p style="font-size: 14px; color: #444;">
            <strong>Catatan:</strong> Pastikan data buku sudah di-input dengan benar sebelum melakukan transaksi.
        </p>
    </div>

</div>
@endsection
