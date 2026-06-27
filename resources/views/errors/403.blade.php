<x-app-layout>
    <div class="flex justify-center items-center min-h-screen">
        <div class="text-center">
            <h1 class="font-bold text-red-500 text-6xl">403</h1>
            <p class="mt-4 text-gray-600 text-xl">Akses Ditolak</p>
            <p class="mt-2 text-gray-500">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
            <a href="{{ route('dashboard') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 mt-6 px-6 py-2 rounded text-white">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</x-app-layout>
