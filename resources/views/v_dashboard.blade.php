
@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-[#5C4033] mb-4">
    Dashboard PetShop
</h1>

<h2 class="text-xl mb-6">
    Halo, <span class="font-semibold">{{ $username }}</span> 👋
</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-lg font-semibold">Total Produk</h3>
        <p class="text-3xl font-bold text-[#D4A574] mt-2">3</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-lg font-semibold">Total Layanan</h3>
        <p class="text-3xl font-bold text-[#D4A574] mt-2">2</p>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <h3 class="text-lg font-semibold">User Aktif</h3>
        <p class="text-3xl font-bold text-[#D4A574] mt-2">1</p>
    </div>

</div>

@endsection

