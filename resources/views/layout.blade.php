<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bun Story</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2 { font-family: 'Fredoka', sans-serif; }
        /* atribut hidden harus menang atas class flex/grid */
        [hidden] { display: none !important; }
        @layer components {
            .card { @apply bg-white rounded-2xl shadow-sm border border-pink-100 p-4; }
            .input { @apply w-full rounded-xl border border-pink-200 p-3 mt-1 mb-3 bg-white; }
            .btn { @apply inline-block text-center rounded-xl bg-pink-500 hover:bg-pink-600 text-white font-bold px-4 py-2 disabled:opacity-50; }
            .btn-light { @apply inline-block text-center rounded-xl border border-pink-200 bg-white text-pink-600 font-semibold px-4 py-2; }
            .chip { @apply rounded-full border border-pink-200 bg-white px-4 py-2 text-sm font-semibold whitespace-nowrap; }
            .chip.on { @apply bg-pink-500 text-white border-pink-500; }
            .step { @apply border-t-4 border-slate-200 pt-2 text-center text-xs text-slate-400; }
            .step.on { @apply border-pink-500 text-pink-600 font-bold; }
        }
    </style>
    @unless (request()->is('admin*'))
        @include('buyer-style')
    @endunless
</head>
<body class="bg-pink-50 text-slate-800">
    <main class="mx-auto p-4 @yield('width', 'max-w-xl')">
        @if (session('success'))
            <div class="card mb-4 !bg-green-50 text-green-700">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="card mb-4 !bg-red-50 text-red-700">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        @yield('content')
    </main>
    @unless (request()->is('admin*'))
        @include('buyer-footer')
    @endunless
    @include('zoom')
    @yield('script')
</body>
</html>
