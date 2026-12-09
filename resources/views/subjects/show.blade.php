
<!DOCTYPE html>
<html lang="bn" x-data="{ darkMode: localStorage.getItem('studynest-theme') === 'dark' }"
      x-init="$watch('darkMode', value => { document.documentElement.classList.toggle('dark', value); localStorage.setItem('studynest-theme', value ? 'dark' : 'light') }); document.documentElement.classList.toggle('dark', darkMode)">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject['name'] }} - StudyNest</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-white">

    <header class="border-b bg-white dark:bg-slate-900 dark:border-slate-800">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <a href="/" class="text-2xl font-bold">
                Study<span class="text-indigo-600">Nest</span>
            </a>

            <button @click="darkMode = !darkMode"
                    class="rounded-xl border px-4 py-2 dark:border-slate-700">
                <span x-show="!darkMode">🌙 Dark</span>
                <span x-show="darkMode" x-cloak>☀️ Light</span>
            </button>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-10">

        <a href="/" class="text-sm font-semibold text-indigo-600">
            ← Back to Home
        </a>

        <section class="mt-6 rounded-3xl bg-gradient-to-r from-indigo-700 to-violet-600 p-8 text-white sm:p-12">
            <p class="text-sm text-indigo-100">BCS Preparation</p>

            <h1 class="mt-3 text-3xl font-bold sm:text-4xl">
                {{ $subject['name'] }}
            </h1>

            <p class="mt-4 max-w-2xl text-indigo-100">
                {{ $subject['description'] }}
            </p>

            <p class="mt-6 text-sm">
                {{ count($subject['chapters']) }} Chapters
            </p>
        </section>

        <section class="mt-12">
            <h2 class="text-2xl font-bold">Chapter List</h2>

            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Select a chapter to study its notes.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                @foreach($subject['chapters'] as $index => $chapter)
                    <a href="{{ route('chapters.show', ['subject' => request()->route('subject'), 'chapter' => $index]) }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-1 hover:border-indigo-400 hover:shadow-lg dark:border-slate-800 dark:bg-slate-900">

                        <div class="flex items-center gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 font-bold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <div class="flex-1">
                                <h3 class="font-bold group-hover:text-indigo-600">
                                    {{ $chapter }}
                                </h3>
                                <p class="mt-1 text-xs text-slate-500">
                                    View Notes →
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach

            </div>
        </section>

    </main>
</body>
</html>
