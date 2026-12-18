
@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="max-w-screen h-screen border-2 bg-[#FFD6FF]/50 flex flex-col items-center justify-center">
        <x-navbar />
        

        <main class="flex-1 w-full border-2 p-5">
            <x-alert />

            {{ $slot }}
        </main>

        <x-footer />
    </div>



</body>
</html>
