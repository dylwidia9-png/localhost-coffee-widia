<x-app-layout>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 text-center">
            <h1 class="text-3xl font-black text-[#4a3728] mb-4">Selamat Datang di Localhost Coffee!</h1>
            <p class="mb-6">Halo, {{ Auth::user()->name }}! Kamu berhasil login.</p>
            
            <a href="{{ route('product') }}" class="bg-[#4a3728] text-white px-6 py-2 rounded-full hover:bg-[#35271d] transition">
                Lihat Menu Kopi
            </a>
        </div>
    </div>
</x-app-layout>