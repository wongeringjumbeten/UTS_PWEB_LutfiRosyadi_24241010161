<nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">

    <!-- Logo -->
    <h1 class="text-xl font-bold text-[#5C4033]">
        LUTFI ANJAY
    </h1>

    <!-- Menu -->
    <div class="flex items-center gap-6">

        <a href="/dashboard" class="text-[#5C4033] hover:text-[#D4A574] font-medium">
            Dashboard
        </a>

        <a href="/profile/{{ $username ?? 'Guest' }}" class="text-[#5C4033] hover:text-[#D4A574] font-medium">
            Profile
        </a>

        <a href="/pengelolaan" class="text-[#5C4033] hover:text-[#D4A574] font-medium">
            Pengelolaan
        </a>

        <!-- Logout -->
        <a href="/"
        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
        Logout
        </a>

    </div>

</nav>
