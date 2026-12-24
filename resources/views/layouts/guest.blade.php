<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sign In') — CourierPlus BoardEval</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        cobalt: {
                            50: '#EEF4FF',
                            100: '#DCE8FF',
                            500: '#2563EB',
                            600: '#1D4ED8',
                            700: '#10379B',
                            800: '#0C2B7A',
                        }
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-full font-sans text-slate-800 antialiased bg-[#F8FAFC]">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Clean Brand & Governance Panel --}}
        <div class="hidden lg:flex lg:col-span-5 bg-white border-r border-slate-200 p-10 flex-col justify-between">
            <div>
                <div class="flex items-center gap-2.5">
                    <div class="relative w-9 h-9 flex items-center justify-center">
                        <span class="w-6 h-6 rounded-full bg-[#10379B] absolute left-0 top-0.5"></span>
                        <span class="w-6 h-6 rounded-full bg-blue-400/90 absolute right-0 bottom-0.5"></span>
                    </div>
                    <span class="text-xl font-extrabold text-slate-900 tracking-tight">BoardEval</span>
                </div>

                <div class="mt-12">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-[#10379B] text-xs font-semibold">
                        NCCG 2018 &bull; 360° Multi-Tier Governance
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Annual &amp; Periodic Board Performance Appraisal
                    </h1>
                    <p class="mt-3 text-sm text-slate-500 leading-relaxed">
                        A secure, confidential workspace for Director Self-Assessments, Committee Chairman reviews, Board Chairman final ratings, and At-a-Glance side-by-side comparison.
                    </p>
                </div>

                <div class="mt-8 space-y-3.5">
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-xs shrink-0">01</div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">3-Tier Structured Evaluation</div>
                            <p class="text-xs text-slate-500 mt-0.5">Director Self-Rating &rarr; Committee Chairman(s) &rarr; Board Chairman.</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0">02</div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">Configurable Blind vs. Visible Scoring</div>
                            <p class="text-xs text-slate-500 mt-0.5">Eliminate anchoring bias or compare prior ratings live via Governance Settings.</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs shrink-0">03</div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">6 Official Board Deliverables</div>
                            <p class="text-xs text-slate-500 mt-0.5">Board, Committee, Anonymized Chairman, Director Scorecards, Action Plan &amp; Training.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-xs text-slate-400">
                &copy; {{ date('Y') }} CourierPlus Corporate Secretariat &bull; Strictly Confidential
            </div>
        </div>

        {{-- Right Auth Card Canvas --}}
        <div class="lg:col-span-7 flex items-center justify-center p-6 sm:p-10">
            @yield('content')
        </div>
    </div>
</body>
</html>
