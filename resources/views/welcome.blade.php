<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('studynest-theme') === 'dark', menuOpen: false, search: '' }"
      x-init="$watch('darkMode', value => { document.documentElement.classList.toggle('dark', value); localStorage.setItem('studynest-theme', value ? 'dark' : 'light') }); document.documentElement.classList.toggle('dark', darkMode)"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyNest - Your Learning Space</title>
    <meta name="description" content="StudyNest - Your personal study notes and learning platform.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-100 transition-colors">

    <!-- Header -->
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-slate-900/90">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6">

            <div class="flex items-center gap-3">
                <button @click="menuOpen = !menuOpen"
                        class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-slate-800"
                        aria-label="Toggle menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <a href="/" class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white">
                        S
                    </div>
                    <span class="text-xl font-bold tracking-tight">
                        Study<span class="text-indigo-600">Nest</span>
                    </span>
                </a>
            </div>

            <div class="hidden items-center gap-6 md:flex">
                <a href="#" class="text-sm font-medium hover:text-indigo-600">Home</a>
                <a href="#subjects" class="text-sm font-medium hover:text-indigo-600">Subjects</a>
                <a href="#notes" class="text-sm font-medium hover:text-indigo-600">Notes</a>
                <a href="#" class="text-sm font-medium hover:text-indigo-600">About</a>
            </div>

            <div class="flex items-center gap-2">
                <button @click="darkMode = !darkMode"
                        class="rounded-xl border border-slate-200 p-2 hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800"
                        aria-label="Toggle dark mode">
                    <span x-show="!darkMode">🌙</span>
                    <span x-show="darkMode" x-cloak>☀️</span>
                </button>

                <a href="#"
                   class="hidden rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 sm:inline-block">
                    Sign In
                </a>
            </div>
        </div>
    </header>

    <!-- Sidebar -->
    <div x-show="menuOpen" x-cloak @click="menuOpen = false"
         class="fixed inset-0 z-40 bg-black/40"></div>

    <aside x-show="menuOpen" x-cloak
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           class="fixed inset-y-0 left-0 z-50 w-72 bg-white p-6 shadow-xl dark:bg-slate-900">

        <div class="mb-8 flex items-center justify-between">
            <span class="text-xl font-bold">StudyNest</span>
            <button @click="menuOpen = false" class="rounded-lg p-2 hover:bg-slate-100 dark:hover:bg-slate-800">✕</button>
        </div>

        <nav class="space-y-2">
            <a href="/" class="block rounded-xl bg-indigo-50 px-4 py-3 font-medium text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">⌂ Home</a>
            <a href="#subjects" @click="menuOpen = false" class="block rounded-xl px-4 py-3 hover:bg-slate-100 dark:hover:bg-slate-800">📚 Subjects</a>
            <a href="#notes" @click="menuOpen = false" class="block rounded-xl px-4 py-3 hover:bg-slate-100 dark:hover:bg-slate-800">📝 My Notes</a>
            <a href="#" class="block rounded-xl px-4 py-3 hover:bg-slate-100 dark:hover:bg-slate-800">🔖 Bookmarks</a>
            <a href="#" class="block rounded-xl px-4 py-3 hover:bg-slate-100 dark:hover:bg-slate-800">⚙️ Settings</a>
        </nav>

        <div class="absolute bottom-6 left-6 right-6 rounded-2xl bg-indigo-50 p-4 dark:bg-indigo-950">
            <p class="font-semibold text-indigo-700 dark:text-indigo-300">Keep Learning!</p>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Small steps lead to big achievements.</p>
        </div>
    </aside>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

        <!-- Hero -->
        <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-600 px-6 py-12 text-white sm:px-10 sm:py-16">
            <div class="max-w-2xl">
                <span class="rounded-full bg-white/15 px-4 py-2 text-sm">Your personal learning space</span>
                <h1 class="mt-6 text-3xl font-bold leading-tight sm:text-5xl">
                    Learn Better.<br>Grow Smarter.
                </h1>
                <p class="mt-4 max-w-xl text-sm leading-7 text-indigo-100 sm:text-base">
                    Organize your study notes, explore subjects and make learning easier with StudyNest.
                </p>

                <div class="mt-8 flex max-w-xl items-center gap-2 rounded-2xl bg-white p-2 shadow-lg">
                    <span class="pl-3 text-xl text-slate-400">⌕</span>
                    <input x-model="search" type="search"
                           placeholder="Search subjects..."
                           class="min-w-0 flex-1 border-0 bg-transparent px-2 py-3 text-sm text-slate-800 outline-none placeholder:text-slate-400 focus:ring-0">
                    <a href="#subjects" class="rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
                        Search
                    </a>
                </div>
            </div>
        </section>

        <!-- Subject Section -->
        <section id="subjects" class="mt-12">
            <div class="mb-6 flex items-end justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Explore</p>
                    <h2 class="mt-1 text-2xl font-bold sm:text-3xl">Browse Subjects</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Choose a subject and start learning.</p>
                </div>
                <a href="#" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">View all →</a>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">

                
                <template x-for="subject in [
                    {name:'Computer Science', icon:'💻', color:'from-blue-500 to-indigo-600', lessons:'12 Chapters'},
                    {name:'Mathematics', icon:'📐', color:'from-violet-500 to-purple-600', lessons:'10 Chapters'},
                    {name:'English', icon:'📖', color:'from-emerald-500 to-teal-600', lessons:'8 Chapters', url:'/subjects/english'},
                    {name:'Bangla', icon:'✍️', color:'from-rose-500 to-pink-600', lessons:'9 Chapters'},
                    {name:'Physics', icon:'⚛️', color:'from-amber-500 to-orange-600', lessons:'7 Chapters'},
                    {name:'Chemistry', icon:'🧪', color:'from-cyan-500 to-blue-600', lessons:'6 Chapters'},
                    {name:'ICT', icon:'🌐', color:'from-fuchsia-500 to-purple-600', lessons:'8 Chapters'},
                    {name:'বাংলাদেশ বিষয়াবলি', icon:'🏛️', color:'from-green-700 via-green-600 to-emerald-500', lessons:'6 Chapters', url:'/subjects/bangladesh-affairs'}
                ]"

                :key="subject.name"
                x-show="subject.name.toLowerCase().includes(search.toLowerCase())">

                    <a :href="subject.url || '#'"
                       class="group block overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">

                        <div class="flex h-28 items-center justify-center bg-gradient-to-br text-5xl text-white sm:h-36"
                             :class="subject.color">
                            <span x-text="subject.icon"></span>
                        </div>

                        <div class="p-4">
                            <h3 class="font-bold group-hover:text-indigo-600" x-text="subject.name"></h3>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400" x-text="subject.lessons"></p>
                            <div class="mt-3 text-sm font-semibold text-indigo-600">Explore →</div>
                        </div>
                    </a>
                </template>
            </div>
        </section>

        <!-- Recent Notes -->
        <section id="notes" class="mt-14">
            <div class="mb-6 flex items-end justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Keep Exploring</p>
                    <h2 class="mt-1 text-2xl font-bold sm:text-3xl">Recently Added Notes</h2>
                </div>
                <a href="#" class="text-sm font-semibold text-indigo-600">View all →</a>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <span class="rounded-lg bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300">Computer Science</span>
                    <h3 class="mt-4 text-lg font-bold">Introduction to Data Communication</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Understand the basics of data transmission and communication systems.</p>
                    <div class="mt-5 flex items-center justify-between text-xs text-slate-400">
                        <span>Updated recently</span>
                        <a href="#" class="font-semibold text-indigo-600">Read Note →</a>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <span class="rounded-lg bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700 dark:bg-purple-950 dark:text-purple-300">Mathematics</span>
                    <h3 class="mt-4 text-lg font-bold">Number System and Conversion</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Learn binary, decimal, octal and hexadecimal number systems.</p>
                    <div class="mt-5 flex items-center justify-between text-xs text-slate-400">
                        <span>Updated recently</span>
                        <a href="#" class="font-semibold text-indigo-600">Read Note →</a>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <span class="rounded-lg bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">ICT</span>
                    <h3 class="mt-4 text-lg font-bold">Introduction to Computer Networks</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">Explore network types, devices and basic networking concepts.</p>
                    <div class="mt-5 flex items-center justify-between text-xs text-slate-400">
                        <span>Updated recently</span>
                        <a href="#" class="font-semibold text-indigo-600">Read Note →</a>
                    </div>
                </article>
            </div>
        </section>

        <!-- Footer -->
        <footer class="mt-16 border-t border-slate-200 py-8 text-center dark:border-slate-800">
            <h3 class="text-lg font-bold">Study<span class="text-indigo-600">Nest</span></h3>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Your knowledge. Your space. Your growth.</p>
            <p class="mt-4 text-xs text-slate-400">© 2026 StudyNest. All rights reserved.</p>
        </footer>

    </main>
</body>
</html>
