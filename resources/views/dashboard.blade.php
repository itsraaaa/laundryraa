
<x-app-layout>

    {{-- Header Dashboard --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-[#756b78]">
            Dashboard Laundry Raa
        </h2>
    </x-slot>

    {{-- Isi Dashboard --}}
    <div class="py-12 bg-[#f8f5f2] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Kartu Utama --}}
            <div class="bg-[#fffdfb] p-6 shadow-sm sm:rounded-xl">

                <h3 class="text-2xl font-bold text-[#756b78]">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h3>

                <p class="mt-2 text-[#8b8189]">
                    Anda login sebagai
                    <strong>{{ ucfirst(Auth::user()->role) }}</strong>.
                </p>

                {{-- Menu Dashboard --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">

                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('layanan.index') }}"
                           class="block bg-[#c8d9ce] hover:bg-[#b7cbbd] text-[#405749] p-6 rounded-xl transition duration-200">

                            <h4 class="text-xl font-bold">
                                Data Layanan
                            </h4>

                            <p class="mt-2">
                                Kelola layanan laundry.
                            </p>
                        </a>
                    @endif

                    <a href="{{ route('transaksi.index') }}"
                       class="block bg-[#d8d1eb] hover:bg-[#c9c0e2] text-[#5d5278] p-6 rounded-xl transition duration-200">

                        <h4 class="text-xl font-bold">
                            Transaksi Laundry
                        </h4>

                        <p class="mt-2">
                            Kelola transaksi pelanggan.
                        </p>
                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
