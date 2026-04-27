@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

<h1 class="text-3xl font-bold text-[#5C4033] mb-6">
    Pengelolaan PetShop
</h1>

<h2 class="text-xl font-semibold mb-4 text-[#5C4033]">Daftar Produk</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    @foreach ($produk as $item)
        <div class="bg-white p-5 rounded-xl shadow hover:scale-105 transition">
            <h3 class="text-lg font-bold text-[#5C4033]">
                {{ $item['nama'] }}
            </h3>

            <p class="text-gray-600 mt-2">
                Harga:
                <span class="font-semibold text-[#D4A574]">
                    Rp {{ number_format($item['harga']) }}
                </span>
            </p>

            <button class="mt-4 w-full bg-[#D4A574] text-white py-2 rounded-lg hover:bg-[#b88b4d]">
                Detail
            </button>
        </div>
    @endforeach
</div>

<h2 class="text-xl font-semibold mb-4 text-[#5C4033]">Layanan</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach ($layanan as $item)
        <div class="bg-white p-5 rounded-xl shadow hover:scale-105 transition">
            <h3 class="text-lg font-bold text-[#5C4033]">
                {{ $item['nama'] }}
            </h3>

            <p class="text-gray-600 mt-2">
                Biaya:
                <span class="font-semibold text-[#D4A574]">
                    Rp {{ number_format($item['harga']) }}
                </span>
            </p>

            <button class="mt-4 w-full bg-[#5C4033] text-white py-2 rounded-lg hover:bg-[#3e2c23]">
                Pesan
            </button>
        </div>
    @endforeach
</div>

</div>

@endsection
