<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetShop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F5E6CA] min-h-screen flex flex-col">

    @include('components.navbar')

    <div class="p-6 flex-1" >
        @yield('content')
    </div>

    @include('components.footer')

</body>
</html>
