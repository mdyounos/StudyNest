@extends('layouts.app')

@section('title', 'Home | StudyNest')

@section('content')

    <main x-data="{ search: '' }" class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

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
                               
                <template x-for="subject in @js(
                    $subjects->map(fn($subject) => [
                        'name' => $subject->name,
                        'slug' => $subject->slug,
                        'icon' => match($subject->slug) {
                            'bangla-literature' => '📚',
                            'bangla-language' => '🔤',
                            'english' => '🔠',
                            'english-literature' => '📖',
                            'bangladesh-affairs' => '🇧🇩',
                            'international-affairs' => '🌍',
                            'geography-environment' => '🌏',
                            'general-science' => '🔬',
                            'computer-technology' => '💻',
                            'mathematical-reasoning' => '🧮',
                            'mental-ability' => '🧠',
                            'ethics-governance' => '⚖️',
                            default => '📘',
                        },
                        'color' => match($subject->slug) {
                            'bangla-literature' => 'from-blue-500 to-indigo-600',
                            'bangla-language' => 'from-violet-500 to-purple-600',
                            'english' => 'from-emerald-500 to-teal-600',
                            'english-literature' => 'from-rose-500 to-pink-600',
                            'bangladesh-affairs' => 'from-green-600 to-emerald-700',
                            'international-affairs' => 'from-cyan-500 to-blue-600',
                            'geography-environment' => 'from-lime-500 to-green-600',
                            'general-science' => 'from-amber-500 to-orange-600',
                            'computer-technology' => 'from-sky-500 to-indigo-600',
                            'mathematical-reasoning' => 'from-fuchsia-500 to-purple-600',
                            'mental-ability' => 'from-pink-500 to-rose-600',
                            'ethics-governance' => 'from-teal-500 to-emerald-600',
                            default => 'from-slate-500 to-slate-700',
                        },
                        'lessons' => $subject->chapters_count . ' Chapters',
                        'url' => route('subjects.show', $subject->slug),
                    ])->values()->all()
                )">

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
@endsection
