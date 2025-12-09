<!DOCTYPE html>
<html>
<head>
    <title>Posts App</title>
    @vite('resources/css/app.css') 
</head>
<body>

    @if (session('success'))
        <p class="text-green-600 text-center  ">
            {{ session('success') }}
        </p>
    @endif

    @yield('content')

</body>
</html>
