<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Chirper') }} - Home</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        /* Adicionando cores do Tailwind 3 para compatibilidade */
        .bg-gray-50 { background-color: #f9fafb; }
        .bg-white { background-color: #ffffff; }
        .text-gray-900 { color: #111827; }
        .text-gray-600 { color: #4b5563; }
        .text-gray-500 { color: #6b7280; }
        .border-gray-200 { border-color: #e5e7eb; }
        .bg-blue-600 { background-color: #2563eb; }
        .hover\:bg-blue-700:hover { background-color: #1d4ed8; }
        .rounded-2xl { border-radius: 1rem; }
    </style>
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gray-50">

    {{-- Header --}}
    <header class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            {{-- Logo --}}
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-blue-500 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">C</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Chirper</h1>
            </div>

            {{-- Botões de Autenticação --}}
            <div class="flex items-center gap-3">
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">
                            Sair
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        Cadastrar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Hero Section (quando não autenticado) --}}
        @guest
            <div class="text-center mb-12">
                <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
                    Bem-vindo ao Chirper
                </h2>
                <p class="text-xl text-gray-600 mb-8">
                    Compartilhe seus pensamentos com o mundo em tempo real
                </p>
                <div class="flex gap-4 justify-center">
                    <a href="{{ route('login') }}" class="px-6 py-3 bg-gray-900 text-white font-medium rounded-lg hover:bg-gray-800 transition-colors">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        Criar Conta
                    </a>
                </div>
            </div>
        @endguest

        {{-- Compose Chirp (quando autenticado) --}}
        @auth
            <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6 shadow-sm">
                <form method="POST" action="#" class="space-y-4">
                    @csrf
                    <textarea
                        name="message"
                        placeholder="O que está em sua mente?"
                        rows="3"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-500
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                               resize-none"
                    ></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            Chirpar
                        </button>
                    </div>
                </form>
            </div>
        @endauth

        {{-- Feed Title --}}
        <h3 class="text-2xl font-bold text-gray-900 mb-6">
            Chirps Recentes
        </h3>

        {{-- Chirps Feed --}}
        <div class="space-y-4">
            {{-- Exemplo de Chirp (quando não há chirps) --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm text-center">
                <div class="flex justify-center mb-4">
                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <p class="text-gray-500 text-lg">
                    Nenhum chirp ainda. Seja o primeiro a chirpar!
                </p>
            </div>

            {{-- Exemplo de Chirp (estrutura para quando houver dados) --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex gap-4">
                    {{-- Avatar --}}
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex-shrink-0 flex items-center justify-center">
                        <span class="text-white font-bold text-lg">J</span>
                    </div>

                    {{-- Conteúdo --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-baseline gap-2 mb-2">
                            <h4 class="font-bold text-gray-900">João Silva</h4>
                            <span class="text-sm text-gray-500">@joaosilva</span>
                            <span class="text-sm text-gray-400">• há 2 horas</span>
                        </div>
                        <p class="text-gray-700 mb-4">
                            Que dia incrível! Acabei de descobrir o Chirper e estou adorando compartilhar meus pensamentos com a comunidade. 🎉
                        </p>

                        {{-- Ações --}}
                        <div class="flex gap-8 text-gray-500 text-sm">
                            <button class="hover:text-blue-500 transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                <span>12</span>
                            </button>
                            <button class="hover:text-blue-500 transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <span>5</span>
                            </button>
                            <button class="hover:text-blue-500 transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                <span>3</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-center text-gray-500 text-sm">
            <p>&copy; 2026 Chirper. Todos os direitos reservados.</p>
        </div>
    </footer>

</body>
</html>
