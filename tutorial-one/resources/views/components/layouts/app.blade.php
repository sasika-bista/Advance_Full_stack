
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

    <div class="max-w-screen min-h-screen max-h-fit border-2 bg-[#FFD6FF]/50 flex flex-col items-center justify-center">
        <x-navbar />
        

        <main class="flex-1 w-full min-h-screen p-5">
            <x-alert />

            {{ $slot }}
        </main>

        <x-footer />
    </div>



</body>
</html>
