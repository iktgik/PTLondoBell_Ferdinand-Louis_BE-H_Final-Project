<!DOCTYPE html>
<html>
<head>
    <title>Londobell</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(to right, #06142E, #0B2447);
            color: white;
        }

        .gold {
            color: #FFD700;
        }

        .card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>

<nav class="bg-blue-950 p-5 shadow-lg border-b border-yellow-500">
    <div class="container mx-auto flex justify-between">
        <h1 class="text-3xl font-bold gold">LONDOBELL</h1>

        <div>
            <a href="/products" class="mr-4 hover:text-yellow-400">Products</a>

            @auth
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="bg-yellow-500 px-4 py-2 rounded text-black font-bold">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<div class="container mx-auto p-10">
    @yield('content')
</div>

</body>
</html>