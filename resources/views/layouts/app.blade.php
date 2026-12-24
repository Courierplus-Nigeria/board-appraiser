<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F8FAFC]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Board Evaluation Platform') — CourierPlus Governance</title>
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
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full font-sans text-slate-800 antialiased bg-[#F8FAFC]"
      @resize.window="isDesktop = window.innerWidth >= 1024"
      x-data="{
          isDesktop: window.innerWidth >= 1024,
          sidebarOpen: false,
          sidebarCollapsed: localStorage.getItem('ba_sidebar_collapsed') === 'true',
          get isMini() { return this.isDesktop && this.sidebarCollapsed; },
          activeRole: localStorage.getItem('ba_preview_role') || 'cosec',
          activeCycle: localStorage.getItem('ba_active_cycle') || '2026 Annual Board Evaluation',
          blindMode: (localStorage.getItem('ba_blind_mode') ?? 'blind') === 'blind',
          multiCommitteeMode: localStorage.getItem('ba_multi_comm_mode') || 'both',
          directorReportScope: localStorage.getItem('ba_director_scope') || 'personal_only',
          globalSearch: '',
          toastMessage: '',
          toggleSidebarCollapse() {
              this.sidebarCollapsed = !this.sidebarCollapsed;
              localStorage.setItem('ba_sidebar_collapsed', this.sidebarCollapsed ? 'true' : 'false');
          },
          setRole(role) {
              this.activeRole = role;
              localStorage.setItem('ba_preview_role', role);
              this.notify('Switched role preview to: ' + this.roleLabel(role));
          },
          setCycle(cycleName) {
              this.activeCycle = cycleName;
              localStorage.setItem('ba_active_cycle', cycleName);
              this.notify('Active evaluation cycle: ' + cycleName);
          },
          setBlindMode(isBlind) {
              this.blindMode = isBlind;
              localStorage.setItem('ba_blind_mode', isBlind ? 'blind' : 'visible');
              this.notify(isBlind ? 'Blind / Independent Scoring Mode enabled' : 'Visible Previous-Stage Ratings enabled');
          },
          roleLabel(r) {
              const map = {
                  cosec: 'Company Secretary',
                  director: 'Board Member (Director)',
                  committee_chair: 'Committee Chairman',
                  board_chair: 'Chairman of the Board'
              };
              return map[r] || r;
          },
          notify(msg) {
              this.toastMessage = msg;
              setTimeout(() => { if (this.toastMessage === msg) this.toastMessage = ''; }, 3400);
          }
      }">

    <div class="min-h-full flex">
        {{-- Mobile Sidebar Overlay --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/30 backdrop-blur-[1px] lg:hidden"></div>

        {{-- Reusable White Sidebar (Circooles Layout) --}}
        @include('layouts.component.sidebar')

        {{-- Main Right Column --}}
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-200"
             :class="isMini ? 'lg:pl-[72px]' : 'lg:pl-64'">
            {{-- Reusable Topbar --}}
            @include('layouts.component.topbar')

            {{-- Main Content Area --}}
            <main class="flex-1 py-7 px-4 sm:px-6 lg:px-8 max-w-[1440px] w-full mx-auto">
                @yield('content')
            </main>

            <footer class="border-t border-slate-200/80 bg-white px-6 py-3.5 text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-2">
                <div>&copy; {{ date('Y') }} CourierPlus Board Evaluation Platform &bull; NCCG 2018 Compliant</div>
                <div class="flex items-center gap-2 text-emerald-600 font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Encrypted Governance Workspace</span>
                </div>
            </footer>
        </div>
    </div>

    {{-- Clean Toast Notification --}}
    <div x-show="toastMessage" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="fixed bottom-5 right-5 z-50 bg-slate-900 text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-2.5 text-xs font-medium">
        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
        <span x-text="toastMessage"></span>
    </div>
</body>
</html>
