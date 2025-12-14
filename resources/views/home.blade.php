<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>The Orchid</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow rounded-lg p-10 max-w-md text-center">
        <h1 class="text-3xl font-bold mb-4">The Orchid</h1>
        <p class="text-gray-600 mb-6">
            Sistema de gestión hotelera
        </p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('login') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Iniciar sesión
            </a>

            <a href="{{ route('register') }}"
               class="px-4 py-2 border rounded hover:bg-gray-50">
                Registrarse
            </a>
        </div>
    </div>

</body>
</html>
