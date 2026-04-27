<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PetShop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F5E6CA] min-h-screen flex justify-center items-center">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-80">
        <h1 class="text-2xl font-bold text-center text-[#5C4033] mb-6">
            Login PetShop
        </h1>

        <form action="/dashboard" method="POST" class="flex flex-col gap-4">
            @csrf

            <input
                type="text"
                name="username"
                placeholder="Masukkan Username"
                class="border p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#D4A574]"
                required
            >

            <button
                type="submit"
                class="bg-[#D4A574] text-white py-2 rounded-lg hover:bg-[#b88b4d] transition">
                Login
            </button>
        </form>
    </div>

</body>
</html>
