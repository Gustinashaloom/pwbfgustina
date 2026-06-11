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
                :root{--bg:#020617;--panel:#0f172a;--surface:#111827;--text:#f8fafc;--muted:#94a3b8;--border:#334155;--primary:#8b5cf6;--primary-light:#a78bfa;--shadow:0 35px 120px rgba(15,23,42,.45);}
                *,*::before,*::after{box-sizing:border-box;}
                html,body{min-height:100%;margin:0;font-family:system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;background:var(--bg);color:var(--text);line-height:1.6;}
                body{background-image:radial-gradient(circle at top left, rgba(99,102,241,.16), transparent 25%),radial-gradient(circle at bottom right, rgba(251,146,60,.18), transparent 18%);}
                a{color:inherit;text-decoration:none;}
                a:hover{text-decoration:underline;}
                .min-h-screen{min-height:100vh;}
                .w-full{width:100%;}
                .max-w-md{max-width:28rem;}
                .px-4{padding-left:1rem;padding-right:1rem;}
                .px-6{padding-left:1.5rem;padding-right:1.5rem;}
                .py-1\.5{padding-top:.375rem;padding-bottom:.375rem;}
                .py-12{padding-top:3rem;padding-bottom:3rem;}
                .py-24{padding-top:6rem;padding-bottom:6rem;}
                .mt-2{margin-top:.5rem;}
                .mt-4{margin-top:1rem;}
                .mt-6{margin-top:1.5rem;}
                .mt-8{margin-top:2rem;}
                .mt-10{margin-top:2.5rem;}
                .space-y-3 > * + *{margin-top:.75rem;}
                .space-y-4 > * + *{margin-top:1rem;}
                .space-y-6 > * + *{margin-top:1.5rem;}
                .inline-flex{display:inline-flex;}
                .items-center{align-items:center;}
                .justify-center{justify-content:center;}
                .rounded-full{border-radius:9999px;}
                .rounded-xl{border-radius:1.25rem;}
                .rounded-2xl{border-radius:1.5rem;}
                .rounded-3xl{border-radius:1.75rem;}
                .border{border:1px solid var(--border);}
                .border-transparent{border-color:transparent;}
                .border-slate-800{border-color:#0f172a;}
                .bg-slate-950{background:#020617;}
                .bg-slate-900{background:#0f172a;}
                .bg-slate-800{background:#1f2937;}
                .text-slate-100{color:#f8fafc;}
                .text-slate-300{color:#cbd5e1;}
                .text-slate-500{color:#64748b;}
                .text-sm{font-size:.875rem;}
                .text-base{font-size:1rem;}
                .font-semibold{font-weight:600;}
                .tracking-wide{letter-spacing:.05em;}
                .uppercase{text-transform:uppercase;letter-spacing:.08em;}
                .shadow-2xl{box-shadow:var(--shadow);}
                .shadow-sm{box-shadow:0 1px 2px rgba(0,0,0,.08);}
                .transition{transition:all .2s ease-in-out;}
                .hover\:bg-slate-800:hover{background:#1f2937;}
                .hover\:bg-amber-500:hover{background:#f59e0b;}
                .hover\:shadow-lg:hover{box-shadow:0 25px 50px rgba(15,23,42,.35);}
                input,select,textarea{width:100%;padding:.95rem 1rem;border:1px solid var(--border);border-radius:1rem;background:#111827;color:#f8fafc;font-size:1rem;transition:border-color .15s ease-in-out,box-shadow .15s ease-in-out;}
                input:focus,textarea:focus,select:focus{outline:none;border-color:rgba(139,92,246,.7);box-shadow:0 0 0 4px rgba(139,92,246,.12);}
                label{display:block;margin-bottom:.5rem;font-weight:600;color:#f8fafc;}
                button,.x-primary-button{display:inline-flex;align-items:center;justify-content:center;padding:.95rem 1.25rem;border:none;border-radius:1rem;font-weight:700;background:linear-gradient(90deg,rgba(251,146,60,1),rgba(234,88,12,1));color:#fff;cursor:pointer;transition:transform .15s ease,background .15s ease;}
                button:hover,.x-primary-button:hover{transform:translateY(-1px);filter:brightness(1.05);}
                .text-center{text-align:center;}
                .max-w-xl{max-width:36rem;}
            </style>
        @endif
    </head>
    <body class="font-sans text-slate-100 antialiased">
        <div class="min-h-screen bg-slate-950 flex items-center justify-center py-12 px-4 sm:px-6">
            <div class="w-full max-w-md p-8 bg-slate-900/95 border border-slate-800 shadow-2xl rounded-[32px] backdrop-blur-xl">
                <div class="mb-6 text-center">
                    <a href="/" class="inline-flex items-center justify-center w-16 h-16 mx-auto rounded-3xl bg-white/5 ring-1 ring-white/10 text-2xl font-bold text-white">
                        {{ strtoupper(config('app.name', 'LU'))[0] ?? 'A' }}
                    </a>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
