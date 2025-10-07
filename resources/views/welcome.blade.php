<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Generator</title>
    @vite('resources/css/app.css')

    <!-- Modern, clean font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-slate-50 via-indigo-50/50 to-purple-50 flex items-center justify-center p-6">

    <main class="w-full max-w-2xl">
        <!-- Glass card -->
        <section class="relative rounded-3xl bg-white/80 backdrop-blur-xl shadow-[0_20px_60px_-25px_rgba(30,41,59,0.25)] ring-1 ring-black/5 overflow-hidden">
            <!-- subtle top accent -->
            <div class="h-1 w-full bg-gradient-to-r from-indigo-500 via-violet-500 to-fuchsia-500"></div>

            <div class="px-10 py-10 md:py-12 text-center">
                <!-- tiny badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm1 15h-2v-2h2Zm0-4h-2V7h2Z"/></svg>
                    Simple, fast & secure
                </div>

                <!-- wordmark -->
                <h1 class="mt-4 text-4xl md:text-5xl font-extrabold tracking-tight">
                    <span class="bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-600 bg-clip-text text-transparent">InvoiceGen</span>
                </h1>

                <p class="mt-3 text-lg md:text-xl font-semibold text-slate-900">
                    Welcome to <span class="text-indigo-600">Invoice Generator</span>
                </p>

                <p class="mt-3 text-slate-600 leading-relaxed max-w-xl mx-auto">
                    Create invoices, email or download PDFs, and keep your customers organized — all in one tidy workspace.
                </p>

                <!-- actions -->
                <div class="mt-8 grid gap-3">
                    <a href="{{ url('/login') }}"
                       class="inline-flex justify-center items-center rounded-2xl px-5 py-3.5 text-base font-semibold text-white
                              bg-gradient-to-r from-indigo-600 to-violet-600 shadow-md shadow-indigo-600/20
                              hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 transition">
                        <!-- lock icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17 8h-1V6a4 4 0 1 0-8 0v2H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2Zm-6 8v-2a1 1 0 0 1 2 0v2a1 1 0 0 1-2 0ZM10 8V6a2 2 0 1 1 4 0v2Z"/></svg>
                        Login
                    </a>

                    <a href="{{ url('/register') }}"
                       class="inline-flex justify-center items-center rounded-2xl px-5 py-3.5 text-base font-semibold
                              text-slate-800 bg-white hover:bg-slate-50 ring-1 ring-slate-200 shadow-sm
                              focus:outline-none focus:ring-2 focus:ring-indigo-500/40 transition">
                        <!-- user-plus icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M15 14a5 5 0 1 0-4-8.66A5 5 0 0 0 15 14Zm-9 1a4 4 0 0 0-4 4v1a1 1 0 0 0 1 1h10.05A7.5 7.5 0 0 1 6 15Zm16 1h-2v-2a1 1 0 1 0-2 0v2h-2a1 1 0 1 0 0 2h2v2a1 1 0 1 0 2 0v-2h2a1 1 0 1 0 0-2Z"/></svg>
                        Register
                    </a>
                </div>

                <!-- tiny reassurance row -->
                <div class="mt-6 flex items-center justify-center gap-4 text-xs text-slate-500">
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm5 9-6 6-3-3 1.414-1.414L11 14.172l4.586-4.586Z"/></svg>
                        No credit card needed
                    </div>
                    <span class="select-none">•</span>
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M5 4h14a1 1 0 0 1 1 1v14l-4-4H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1Z"/></svg>
                        Exports as PDF
                    </div>
                </div>
            </div>
        </section>

        <p class="text-center text-xs text-slate-400 mt-6">
            © {{ date('Y') }} Invoice Generator
        </p>
    </main>

</body>
</html>
