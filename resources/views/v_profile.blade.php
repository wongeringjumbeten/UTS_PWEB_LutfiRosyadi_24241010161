@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <h1 class="text-3xl font-bold text-[#5C4033] mb-6">
        Profile Pengguna
    </h1>

    <div class="bg-white rounded-2xl shadow-lg p-6 flex flex-col md:flex-row items-center gap-6">

        <div class="flex-1">

            <h2 class="text-2xl font-bold text-[#5C4033] mb-2">
                {{ $username }}
            </h2>

            <p class="text-gray-600 mb-4">
                Admin PetShop
            </p>

            <div class="space-y-2 text-[#5C4033]">
                <p>Email: {{ $username }}@petshop.com</p>
                <p>Lokasi: Indonesia</p>
                <p>Bergabung: 2026</p>
            </div>

        </div>

    </div>

    <div class="mt-6 flex gap-4">

        <a href="/dashboard"
        class="bg-[#5C4033] text-white px-5 py-2 rounded-lg hover:bg-[#3e2c23] transition">
            Kembali ke Dashboard
        </a>

        <a href="/pengelolaan"
        class="bg-[#D4A574] text-white px-5 py-2 rounded-lg hover:bg-[#b88b4d] transition">
            Lihat Pengelolaan
        </a>

    </div>

</div>

@endsection
