<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - LearnCheck</title>
    {{-- Kita pakai CDN Tailwind biar gak ribet compile asset --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Font Google biar cantik --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen px-4">

    <div class="max-w-lg w-full text-center">
        {{-- Ilustrasi / Ikon --}}
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-red-100 mb-4">
                <svg class="w-12 h-12 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Akses Dibatasi</h1>
            <p class="text-lg text-gray-600">
                Ups! Anda tidak memiliki izin untuk masuk ke area ini.
            </p>
        </div>

        {{-- Penjelasan Masuk Akal buat Dosen --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8 text-left">
            <h3 class="font-bold text-gray-800 mb-2 flex items-center">
                <svg class="w-5 h-5 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Kemungkinan Penyebab:
            </h3>
            <ul class="text-sm text-gray-600 list-disc list-inside space-y-1">
                <li>Anda sedang login menggunakan akun <b>Mahasiswa</b>.</li>
                <li>Akun Mahasiswa tidak bisa mengakses Dashboard Dosen.</li>
                <li>Sesi login Anda mungkin tertukar di browser ini.</li>
            </ul>
        </div>

        {{-- Tombol Solusi (Pintu Darurat) --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            {{-- Tombol Keluar Paksa (PENTING: Arahkan ke rute /keluar yang kita buat kemarin) --}}
            <a href="{{ url('/keluar') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Logout & Login Ulang
            </a>

            <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition">
                Kembali ke Halaman Depan
            </a>
        </div>
        
        <p class="mt-8 text-xs text-gray-400">Error Code: 403 Forbidden</p>
    </div>

</body>
</html>