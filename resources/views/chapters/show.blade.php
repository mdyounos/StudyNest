<!DOCTYPE html>
<html lang="bn"
      x-data="{
        darkMode: localStorage.getItem('studynest-theme') === 'dark',
        banglaNote: '',
        englishNote: '',
        saved: false,
        bookmarked: false
      }"
      x-init="
        document.documentElement.classList.toggle('dark', darkMode);
        $watch('darkMode', value => {
          document.documentElement.classList.toggle('dark', value);
          localStorage.setItem('studynest-theme', value ? 'dark' : 'light');
        });
      ">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $chapterName }} - StudyNest</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-white"
      x-data="{
        darkMode: localStorage.getItem('studynest-theme') === 'dark',
        bookmarked: false
      }"
      x-init="
        document.documentElement.classList.toggle('dark', darkMode);
        $watch('darkMode', value => {
          document.documentElement.classList.toggle('dark', value);
          localStorage.setItem('studynest-theme', value ? 'dark' : 'light');
        });
      ">

<main class="mx-auto max-w-7xl px-5 py-8">

    <a href="{{ route('subjects.show', $subjectSlug) }}"
       class="text-sm font-semibold text-indigo-600">
        ← Back to {{ $subjectName }}
    </a>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-indigo-600">BCS Preparation</p>
            <h1 class="mt-2 text-3xl font-bold">{{ $chapterName }}</h1>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Study and organize your learning notes.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <button @click="bookmarked = !bookmarked"
                    class="rounded-xl border px-4 py-2 dark:border-slate-700">
                <span x-show="!bookmarked">☆ Bookmark</span>
                <span x-show="bookmarked" x-cloak>★ Bookmarked</span>
            </button>

            <button @click="window.print()"
                    class="rounded-xl bg-indigo-600 px-4 py-2 text-white">
                🖨 Print
            </button>
        </div>
    </div>

    <form method="POST" action="{{ route('chapters.save', ['subject' => $subjectSlug, 'chapter' => $chapterIndex]) }}">
    @csrf
    <div class="mt-8 grid gap-6 lg:grid-cols-2">

        <!-- Bangla Notes -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">

            <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
                <div>
                    <h2 class="text-lg font-bold">🇧🇩 বাংলা নোট</h2>
                    <p class="mt-1 text-xs text-slate-500">Write your study notes here</p>
                </div>
                <span class="rounded-lg bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600 dark:bg-indigo-950">
                    Editor
                </span>
            </div>

            <div class="p-5">
                <textarea name="bangla_note"
                rows="16"
                placeholder="এখানে আপনার বাংলা নোট লিখুন..."
                class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-8 outline-none focus:border-indigo-500 dark:border-slate-700 dark:bg-slate-950">{{ old('bangla_note', $note->bangla_note) }}</textarea>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <span class="text-xs text-slate-500"
                          x-text="banglaNote.length + ' characters'"></span>

                    <button @click="saved = true"
                            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">
                        💾 Save Note
                    </button>
                </div>

                <p x-show="saved" x-cloak
                   class="mt-3 text-sm text-green-600">
                    Note marked as saved.
                </p>
            </div>
        </section>

        <!-- English Translation -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">

            <div class="flex items-center justify-between border-b border-slate-200 p-5 dark:border-slate-800">
                <div>
                    <h2 class="text-lg font-bold">🇬🇧 English Translation</h2>
                    <p class="mt-1 text-xs text-slate-500">English version of your notes</p>
                </div>
                <span class="rounded-lg bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 dark:bg-green-950 dark:text-green-300">
                    Translation
                </span>
            </div>

            <div class="p-5">
                <textarea name="english_note"
                rows="16"
                placeholder="এখানে English translation লিখুন..."
                class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm leading-8 outline-none focus:border-green-500 dark:border-slate-700 dark:bg-slate-950">{{ old('english_note', $note->english_note) }}</textarea>
                    <p class="mt-4 text-xs text-slate-500">
                    English translation can be edited here.
                </p>
            </div>
        </section>

    </div>
            <div class="mt-5 flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">
                    💾 Save Notes
                </button>
            </div>
    </form>

    <div class="mt-8 rounded-2xl bg-indigo-50 p-5 dark:bg-indigo-950">
        <h3 class="font-bold text-indigo-800 dark:text-indigo-200">
            💡 Study Tip
        </h3>
        <p class="mt-2 text-sm text-indigo-700 dark:text-indigo-300">
            Write concise notes, highlight important facts and revise regularly
            for your BCS Preliminary and Written examinations.
        </p>
    </div>

</main>
</body>
</html>
