<!DOCTYPE html>
<html lang="bn"
      x-data="{
          darkMode: localStorage.getItem('studynest-theme') === 'dark',
          menuOpen: false,
          search: ''
      }"
      x-init="
          $watch('darkMode', value => {
              document.documentElement.classList.toggle('dark', value);
              localStorage.setItem('studynest-theme', value ? 'dark' : 'light');
          });
          document.documentElement.classList.toggle('dark', darkMode);
      "
      :class="{ 'dark': darkMode }">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'StudyNest - Your Learning Space')</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
          content="StudyNest - Your personal study notes and learning platform.">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <script src="{{ asset('tinymce/tinymce.min.js') }}"></script>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
</head>

<body class="bg-slate-50 text-slate-800
             dark:bg-slate-950 dark:text-slate-100
             transition-colors">

    <!-- HEADER -->
    <header class="sticky top-0 z-40 border-b border-slate-200
                   bg-white/90 backdrop-blur
                   dark:border-slate-800 dark:bg-slate-900/90">

        <div class="mx-auto flex h-16 max-w-7xl
                    items-center justify-between px-4 sm:px-6">

            <div class="flex items-center gap-3">

                <button type="button"
                        @click="menuOpen = !menuOpen"
                        class="rounded-lg p-2 hover:bg-slate-100
                               dark:hover:bg-slate-800"
                        aria-label="Toggle menu">
                    ☰
                </button>

                <a href="/" class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center
                                justify-center rounded-xl
                                bg-indigo-600 text-lg font-bold text-white">
                        S
                    </div>

                    <span class="text-xl font-bold tracking-tight">
                        Study<span class="text-indigo-600">Nest</span>
                    </span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden items-center gap-6 md:flex">
                <a href="/" class="text-sm font-medium hover:text-indigo-600">
                    Home
                </a>

                <a href="{{ url('/#subjects') }}"
                   class="text-sm font-medium hover:text-indigo-600">
                    Subjects
                </a>

                <a href="{{ url('/#notes') }}"
                   class="text-sm font-medium hover:text-indigo-600">
                    Notes
                </a>

                <a href="#"
                   class="text-sm font-medium hover:text-indigo-600">
                    About
                </a>
            </nav>

            <div class="flex items-center gap-2">

                <!-- Dark Mode -->
                <button type="button"
                        @click="darkMode = !darkMode"
                        class="rounded-xl border border-slate-200 p-2
                               hover:bg-slate-100
                               dark:border-slate-700
                               dark:hover:bg-slate-800"
                        aria-label="Toggle dark mode">

                    <span x-show="!darkMode">🌙</span>
                    <span x-show="darkMode" x-cloak>☀️</span>
                </button>

                <!-- Sign In Placeholder -->
                <a href="#"
                   class="hidden rounded-xl bg-indigo-600
                          px-4 py-2 text-sm font-semibold text-white
                          hover:bg-indigo-700 sm:inline-block">
                    Sign In
                </a>

            </div>
        </div>
    </header>

    <!-- SIDEBAR OVERLAY -->
    <div x-show="menuOpen"
         x-cloak
         @click="menuOpen = false"
         class="fixed inset-0 z-40 bg-black/40">
    </div>

    <!-- SIDEBAR -->
    <aside x-show="menuOpen"
           x-cloak
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           class="fixed inset-y-0 left-0 z-50 w-72
                  bg-white p-6 shadow-xl dark:bg-slate-900">

        <div class="mb-8 flex items-center justify-between">

            <span class="text-xl font-bold">StudyNest</span>

            <button type="button"
                    @click="menuOpen = false"
                    class="rounded-lg p-2 hover:bg-slate-100
                           dark:hover:bg-slate-800">
                ✕
            </button>
        </div>

        <nav class="space-y-2">

            <a href="/"
               class="block rounded-xl bg-indigo-50 px-4 py-3
                      font-medium text-indigo-700
                      dark:bg-indigo-950 dark:text-indigo-300">
                ⌂ Home
            </a>

            <a href="{{ url('/#subjects') }}"
               @click="menuOpen = false"
               class="block rounded-xl px-4 py-3
                      hover:bg-slate-100 dark:hover:bg-slate-800">
                📚 Subjects
            </a>

            <a href="{{ url('/#notes') }}"
               @click="menuOpen = false"
               class="block rounded-xl px-4 py-3
                      hover:bg-slate-100 dark:hover:bg-slate-800">
                📝 My Notes
            </a>

            <a href="#"
               class="block rounded-xl px-4 py-3
                      hover:bg-slate-100 dark:hover:bg-slate-800">
                🔖 Bookmarks
            </a>

            <a href="#"
               class="block rounded-xl px-4 py-3
                      hover:bg-slate-100 dark:hover:bg-slate-800">
                ⚙️ Settings
            </a>

        </nav>

        <div class="absolute bottom-6 left-6 right-6
                    rounded-2xl bg-indigo-50 p-4
                    dark:bg-indigo-950">

            <p class="font-semibold text-indigo-700 dark:text-indigo-300">
                Keep Learning!
            </p>

            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                Small steps lead to big achievements.
            </p>
        </div>

    </aside>

    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

</body>
</html>