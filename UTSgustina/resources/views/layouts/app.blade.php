<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
            @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
                @vite(['resources/css/app.css', 'resources/js/app.js'])
            @else
                <style>
                    :root{--bg:#f8fafc;--panel:#ffffff;--surface:#eff6ff;--text:#0f172a;--muted:#475569;--border:#cbd5e1;--primary:#4338ca;--primary-light:#6366f1;--shadow:0 20px 50px rgba(15,23,42,.08);}
                    *,*::before,*::after{box-sizing:border-box;}
                    html,body{min-height:100%;margin:0;font-family:system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;}
                    body{background-image:radial-gradient(circle at top left, rgba(67,56,202,.08), transparent 25%),radial-gradient(circle at bottom right, rgba(99,102,241,.08), transparent 20%);}
                    a{color:var(--primary);text-decoration:none;}
                    a:hover{text-decoration:underline;}
                    .min-h-screen{min-height:100vh;}
                    .w-full{width:100%;}
                    .max-w-7xl{max-width:80rem;}
                    .mx-auto{margin-left:auto;margin-right:auto;}
                    .px-4{padding-left:1rem;padding-right:1rem;}
                    .px-6{padding-left:1.5rem;padding-right:1.5rem;}
                    .py-4{padding-top:1rem;padding-bottom:1rem;}
                    .py-6{padding-top:1.5rem;padding-bottom:1.5rem;}
                    .pt-6{padding-top:1.5rem;}
                    .mt-4{margin-top:1rem;}
                    .mt-6{margin-top:1.5rem;}
                    .mb-4{margin-bottom:1rem;}
                    .mt-2{margin-top:.5rem;}
                    .rounded-md{border-radius:.75rem;}
                    .rounded-lg{border-radius:1rem;}
                    .rounded-full{border-radius:9999px;}
                    .border{border:1px solid var(--border);}
                    .border-b{border-bottom:1px solid #e2e8f0;}
                    .border-gray-100{border-color:#e5e7eb;}
                    .border-gray-200{border-color:#e5e7eb;}
                    .bg-white{background:#ffffff;}
                    .bg-gray-100{background:#f8fafc;}
                    .bg-opacity-80{opacity:.8;}
                    .text-gray-800{color:#1e293b;}
                    .shadow-xl{box-shadow:0 25px 50px rgba(15,23,42,.12);}
                    .border-[#e2e8f0]{border-color:#e2e8f0;}
                    .text-gray-400{color:#94a3b8;}
                    .text-gray-200{color:#e2e8f0;}
                    .text-sm{font-size:.875rem;}
                    .font-medium{font-weight:500;}
                    .font-semibold{font-weight:600;}
                    .leading-tight{line-height:1.25;}
                    .flex{display:flex;}
                    .inline-flex{display:inline-flex;}
                    .items-center{align-items:center;}
                    .justify-between{justify-content:space-between;}
                    .justify-center{justify-content:center;}
                    .gap-4{gap:1rem;}
                    .space-x-8 > * + *{margin-left:2rem;}
                    .space-y-1 > * + *{margin-top:.25rem;}
                    .space-y-6 > * + *{margin-top:1.5rem;}
                    .overflow-hidden{overflow:hidden;}
                    .relative{position:relative;}
                    .hidden{display:none;}
                    .block{display:block;}
                    .h-16{height:4rem;}
                    .h-9{height:2.25rem;}
                    .h-20{height:5rem;}
                    .w-20{width:5rem;}
                    .w-auto{width:auto;}
                    .fill-current{fill:currentColor;}
                    .sm\:hidden{display:none;}
                    .sm\:flex{display:flex;}
                    .sm\:items-center{align-items:center;}
                    .sm\:ms-6{margin-left:1.5rem;}
                    .sm\:ms-10{margin-left:2.5rem;}
                    .sm\:-my-px{margin-top:-1px;margin-bottom:-1px;}
                    .sm\:px-6{padding-left:1.5rem;padding-right:1.5rem;}
                    .lg\:px-8{padding-left:2rem;padding-right:2rem;}
                    .sm\:rounded-lg{border-radius:.75rem;}
                    .ms-1{margin-left:.25rem;}
                    .focus\:outline-none:focus{outline:none;}
                    .hover\:bg-gray-100:hover{background:#f1f5f9;}
                    .dark\:bg-gray-900{background:#0f172a;}
                    .dark\:text-gray-200{color:#e2e8f0;}
                    .dark\:text-gray-400{color:#94a3b8;}
                    .dark\:hover\:text-gray-300:hover{color:#cbd5e1;}
                    .dark\:hover\:bg-gray-900:hover{background:#0f172a;}
                    input,select,textarea{width:100%;padding:.9rem 1rem;border:1px solid var(--border);border-radius:.5rem;background:#fff;color:var(--text);font-size:1rem;transition:border-color .15s ease-in-out,box-shadow .15s ease-in-out;}
                    input:focus,textarea:focus,select:focus{outline:none;border-color:var(--primary-light);box-shadow:0 0 0 4px rgba(99,102,241,.12);}
                    label{display:block;margin-bottom:.5rem;font-weight:600;color:#0f172a;}
                    nav{background:#ffffff;border-bottom:1px solid #e5e7eb;}
                    header{background:#ffffff;}
                    header .shadow{box-shadow:0 10px 30px rgba(15,23,42,.08);}
                    button,.x-primary-button{display:inline-flex;align-items:center;justify-content:center;padding:.85rem 1.05rem;border:none;border-radius:1rem;font-weight:700;background:var(--primary);color:#fff;cursor:pointer;transition:transform .15s ease,background .15s ease;}
                    button:hover,.x-primary-button:hover{background:var(--primary-light);transform:translateY(-1px);}
                    .shadow-sm{box-shadow:0 1px 2px rgba(0,0,0,.08);}
                    .tracking-wide{letter-spacing:.05em;}
                    .uppercase{text-transform:uppercase;letter-spacing:.08em;}
                </style>
        @endif
    </head>
    <body class="font-sans antialiased">
        @php $dashboardMode = request()->routeIs('dashboard'); @endphp
        <div class="min-h-screen {{ $dashboardMode ? 'bg-slate-950 text-slate-100' : 'bg-gray-100 text-gray-900' }}">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="{{ $dashboardMode ? 'bg-slate-950 border-b border-slate-900 shadow-none' : 'bg-white dark:bg-gray-800 shadow-xl border-b border-[#e2e8f0]' }}">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="py-10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
