<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &mdash; {{ config('app.name', 'Chirper') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        .bg-gray-50 { background-color: #f9fafb; }
        .bg-white { background-color: #ffffff; }
        .text-gray-900 { color: #111827; }
        .text-gray-700 { color: #374151; }
        .text-gray-500 { color: #6b7280; }
        .border-gray-200 { border-color: #e5e7eb; }
        .bg-indigo-600 { background-color: #4f46e5; }
        .hover\:bg-indigo-700:hover { background-color: #4338ca; }
        .rounded-2xl { border-radius: 1rem; }
    </style>
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        {{-- Logo / Título --}}
        <div class="text-center mb-8">
            <h1 class="text-4xl font-semibold text-gray-900 tracking-tight">
                Chirper
            </h1>
            <p class="mt-2 text-sm text-gray-500">Entre na sua conta para continuar</p>
        </div>

        {{-- Card do formulário --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Campo E-mail --}}
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                        E-mail
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="voce@exemplo.com"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400
                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                               @error('email') border-red-400 bg-red-50 @enderror"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Campo Senha --}}
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Senha
                        </label>
                        {{-- Link para recuperação de senha (futuro) --}}
                        {{-- <a href="#" class="text-xs text-indigo-600 hover:underline">Esqueceu a senha?</a> --}}
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400
                               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                               @error('password') border-red-400 bg-red-50 @enderror"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lembrar de mim --}}
                <div class="flex items-center mb-6">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >
                    <label for="remember" class="ml-2 block text-sm text-gray-600">
                        Lembrar de mim
                    </label>
                </div>

                {{-- Botão de login --}}
                <button
                    type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white
                           hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                           transition-colors duration-150"
                >
                    Entrar
                </button>
            </form>

        </div>

        {{-- Link para cadastro (futuro) --}}
        <p class="mt-6 text-center text-sm text-gray-500">
            Não tem uma conta?
            <a href="#" class="font-medium text-indigo-600 hover:underline">Cadastre-se</a>
        </p>

    </div>

</body>
</html>
