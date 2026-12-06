@extends('legal.layout')

@section('title', 'Kebijakan Privasi')
@section('heading', 'Kebijakan Privasi Arena SKD')
@section('subheading', 'Transparansi pengelolaan data akun, hasil simulasi CAT CPNS, dan hak penghapusan akun.')

@section('content')
    <h2>1. Data Akun yang Kami Kumpulkan</h2>
    <p>Untuk menjalankan fitur simulasi CAT SKD CPNS secara personal, Arena SKD hanya mengumpulkan informasi akun minimum yang Anda berikan saat mendaftar atau memperbarui profil:</p>
    <ul>
        <li><strong>Identitas Akun:</strong> Nama lengkap, alamat email, dan kata sandi (disimpan dalam bentuk <em>hash</em> terenkripsi, tidak pernah dalam teks biasa).</li>
        <li><strong>Preferensi Seleksi:</strong> Target formasi CPNS pilihan Anda (<em>Umum</em>, <em>Cumlaude/Diaspora</em>, atau <em>Disabilitas/Putra-Putri Papua</em>) guna menyesuaikan durasi ujian dan ambang batas kelulusan.</li>
    </ul>

    <h2>2. Penyimpanan Skor Latihan CAT &amp; Progres Belajar</h2>
    <p>Seluruh aktivitas latihan Anda disimpan secara aman pada basis data terproteksi agar riwayat evaluasi tetap tersedia lintas sesi dan perangkat:</p>
    <ul>
        <li><strong>Riwayat Sesi &amp; Jawaban:</strong> Jawaban soal pada Simulasi CAT Penuh, Latihan Fokus Per Subtes (TWK, TIU, TKP), serta Latihan Kilat beserta rincian skor akhir dan status Passing Grade.</li>
        <li><strong>Gamifikasi:</strong> Akumulasi XP, Daily Streak, dan Tier Liga mingguan untuk memotivasi konsistensi belajar.</li>
        <li><strong>Token Sesi Lokal:</strong> Token autentikasi Sanctum disimpan aman di penyimpanan lokal aplikasi agar Anda tidak perlu login berulang kali.</li>
    </ul>

    <h2>3. Keamanan &amp; Berbagi Data</h2>
    <p>Arena SKD berkomitmen menjaga kerahasiaan data peserta. Kami <strong>tidak pernah menjual, menyewakan, atau membagikan</strong> alamat email maupun data skor pribadi Anda kepada pihak ketiga untuk keperluan iklan.</p>

    <h2>4. Hak Penghapusan Akun Permanen</h2>
    <div class="callout">
        <strong>Kontrol Penuh di Tangan Anda:</strong> Anda berhak menghapus akun dan seluruh data terkait kapan saja melalui menu <strong>Profil &amp; Pengaturan &rarr; Hapus Akun Permanen</strong> di aplikasi Arena SKD (atau melalui endpoint terautentikasi <code>DELETE /api/profile</code>).
    </div>
    <p>Setelah konfirmasi penghapusan akun diproses, seluruh data profil, token akses aktif, riwayat sesi ujian, jawaban tersimpan, serta laporan soal Anda akan dihapus secara permanen dan tidak dapat dipulihkan.</p>
@endsection
