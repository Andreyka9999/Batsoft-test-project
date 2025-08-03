<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Sākumlapa | Uzdevumu projekts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-lg shadow p-10 max-w-md w-full text-center">
        <h1 class="text-3xl font-bold mb-6 text-indigo-700">Uzdevumu sistēma</h1>
        <p class="mb-8 text-gray-600">Lai turpinātu, lūdzu autorizējies vai reģistrējies!</p>
        <div class="flex flex-col space-y-3">
            <a href="{{ route('login') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded font-semibold transition">
                Autorizēties
            </a>
            <a href="{{ route('register') }}"
               class="border border-indigo-600 text-indigo-700 py-2 rounded font-semibold transition hover:bg-indigo-50">
                Reģistrēties
            </a>
        </div>
    </div>
</body>
</html>
