@extends('layouts.app')

@section('title', $subject->name . ' | StudyNest')

@section('content')

<main class="mx-auto max-w-7xl px-5 pb-20 pt-8">


    <!-- Breadcrumb -->

    <nav class="mb-7 flex items-center gap-2 text-sm
                text-slate-500 dark:text-slate-400">

        <a href="/"
           class="transition hover:text-indigo-600">
            Home
        </a>

        <span>›</span>

        <span class="font-semibold text-indigo-600
                     dark:text-indigo-400">
            {{ $subject->name }}
        </span>

    </nav>


    <!-- ================= HERO ================= -->

    <section class="relative overflow-hidden rounded-[2rem]
                    bg-gradient-to-br from-indigo-700
                    via-indigo-600 to-violet-600
                    px-7 py-12 text-white
                    shadow-xl shadow-indigo-500/10
                    sm:px-12 sm:py-16">

        <!-- Decorative Pattern -->
        <div class="hero-pattern absolute inset-0"></div>

        <!-- Decorative Circles -->
        <div class="absolute -right-20 -top-24
                    h-72 w-72 rounded-full
                    bg-white/10 blur-2xl"></div>

        <div class="absolute -bottom-28 right-40
                    h-64 w-64 rounded-full
                    bg-purple-400/20 blur-3xl"></div>


        <div class="relative z-10 max-w-3xl">

            <!-- Badge -->
            <div class="mb-6 inline-flex items-center gap-2
                        rounded-full border border-white/20
                        bg-white/10 px-4 py-2
                        text-xs font-bold tracking-wide
                        text-indigo-50 backdrop-blur">

                <span class="h-2 w-2 rounded-full
                             bg-emerald-400"></span>

                BCS PREPARATION

            </div>


            <!-- Subject Name -->
            <h1 class="text-4xl font-extrabold
                       leading-tight tracking-tight
                       sm:text-5xl">

                {{ $subject->name }}

            </h1>


            <!-- Description -->
            <p class="mt-5 max-w-2xl text-base
                      leading-8 text-indigo-100 sm:text-lg">

                {{ $subject->description }}

            </p>


            <!-- Hero Bottom -->
            <div class="mt-9 flex flex-wrap items-center gap-4">

                <div class="inline-flex items-center gap-3
                            rounded-2xl border border-white/20
                            bg-white/10 px-5 py-3 backdrop-blur">

                    <span class="text-2xl">📖</span>

                    <div>
                        <p class="text-xs text-indigo-200">
                            Total Chapters
                        </p>

                        <p class="text-lg font-extrabold">
                            {{ $chapters->count() }}
                        </p>
                    </div>

                </div>


                <a href="#chapters"
                   class="inline-flex items-center gap-2
                          rounded-2xl bg-white px-6 py-4
                          text-sm font-bold text-indigo-700
                          shadow-lg transition
                          hover:-translate-y-1
                          hover:bg-indigo-50">

                    Explore Chapters
                    <span>↗</span>

                </a>

            </div>

        </div>

    </section>



    <!-- ================= CHAPTER SECTION ================= -->

    <section id="chapters" class="mt-14 scroll-mt-28">


        <!-- Section Header -->

        <div class="mb-7 flex flex-col gap-5
                    sm:flex-row sm:items-end
                    sm:justify-between">

            <div>

                <div class="mb-3 inline-flex items-center gap-2
                            rounded-full bg-indigo-50
                            px-3 py-1.5 text-xs font-bold
                            text-indigo-600
                            dark:bg-indigo-950/60
                            dark:text-indigo-300">

                    📚 YOUR LEARNING CONTENT

                </div>

                <h2 class="text-3xl font-extrabold
                           tracking-tight sm:text-4xl">

                    Explore Chapters<span class="text-indigo-600">.</span>

                </h2>

                <p class="mt-3 text-sm leading-6
                          text-slate-500 dark:text-slate-400">

                    Select a chapter and start exploring your study notes.

                </p>

            </div>


            <!-- Chapter Count -->

            <div class="inline-flex w-fit items-center gap-2
                        rounded-xl border border-slate-200
                        bg-white px-4 py-3 text-sm
                        font-semibold text-slate-600
                        dark:border-slate-800
                        dark:bg-slate-900
                        dark:text-slate-300">

                <span class="text-indigo-600">▦</span>

                    {{ $chapters->count() }} Chapters

            </div>

        </div>



        <!-- ================= SEARCH ================= -->

        <div class="relative mb-8">

            <span class="pointer-events-none absolute
                         left-5 top-1/2 -translate-y-1/2
                         text-xl text-slate-400">

                🔎

            </span>

            <input type="text"
                   x-model="search"
                   placeholder="Search chapters..."
                   aria-label="Search chapters"
                   class="w-full rounded-2xl border
                          border-slate-200 bg-white
                          py-4 pl-14 pr-5 text-sm
                          text-slate-800 shadow-sm
                          outline-none transition
                          focus:border-indigo-500
                          focus:ring-4 focus:ring-indigo-500/10
                          dark:border-slate-800
                          dark:bg-slate-900
                          dark:text-white
                          dark:placeholder-slate-500">

        </div>



        <div class="mb-8 rounded-2xl border border-slate-200
            bg-white p-6 shadow-sm
            dark:border-slate-800 dark:bg-slate-900">

            <h3 class="mb-4 text-xl font-bold">
                ➕ Add New Chapter
            </h3>

            <form method="POST"
                action="{{ route('chapters.store', $subject->slug) }}"
                class="flex flex-col gap-3 sm:flex-row">

                @csrf

                <input type="text"
                    name="name"
                    required
                    maxlength="255"
                    placeholder="Enter chapter name"
                    class="flex-1 rounded-xl border border-slate-200
                            bg-slate-50 px-4 py-3
                            dark:border-slate-700
                            dark:bg-slate-800">

                <button type="submit"
                        class="rounded-xl bg-indigo-600 px-6 py-3
                            font-semibold text-white
                            hover:bg-indigo-700">
                    Add Chapter
                </button>

            </form>

            @error('name')
                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
            @enderror

        </div>
        <!-- ================= CHAPTER CARDS ================= -->

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">


            @foreach($chapters as $index => $chapter)

                <div
                    x-data="{ editing: false }"
                    x-show="search.trim() === '' ||
                        @js(mb_strtolower($chapter->name)).includes(search.trim().toLocaleLowerCase())"
                    class="group relative flex flex-col justify-between
                        overflow-hidden rounded-2xl border border-slate-200
                        bg-white p-6 shadow-sm transition-all duration-300
                        hover:-translate-y-1 hover:border-indigo-300
                        hover:shadow-xl hover:shadow-indigo-500/10
                        dark:border-slate-800 dark:bg-slate-900
                        dark:hover:border-indigo-500/50">

                    <div class="absolute inset-x-0 top-0 h-1
                                bg-gradient-to-r from-indigo-500 to-violet-500
                                opacity-0 transition-opacity
                                group-hover:opacity-100"></div>

                    <div>
                        <div class="mb-6 flex items-center justify-between">

                            <div class="flex h-14 w-14 items-center justify-center
                                        rounded-2xl bg-indigo-50 text-xl font-extrabold
                                        text-indigo-600 transition
                                        group-hover:bg-indigo-600 group-hover:text-white
                                        dark:bg-indigo-950 dark:text-indigo-300">

                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}

                            </div>

                            <span class="rounded-full bg-slate-100 px-3 py-1.5
                                        text-[11px] font-bold uppercase tracking-wider
                                        text-slate-500 dark:bg-slate-800
                                        dark:text-slate-400">
                                Chapter
                            </span>
                        </div>

                        <h3 class="min-h-[56px] text-lg font-bold leading-7">
                            {{ $chapter->name }}
                        </h3>
                    </div>

                    <!-- View Chapter -->
                    <a href="{{ route('chapters.show', [
                            'subject' => $subject->slug,
                            'chapter' => $chapter->id
                        ]) }}"
                    class="mt-6 flex items-center justify-between
                            rounded-xl bg-indigo-50 px-4 py-3
                            font-semibold text-indigo-600 transition
                            hover:bg-indigo-100
                            dark:bg-indigo-950 dark:text-indigo-300">

                        <span>View Study Notes</span>
                        <span>→</span>
                    </a>

                    <!-- Edit / Delete Buttons -->
                    <div class="mt-4 flex gap-3">

                        <button type="button"
                                @click="editing = !editing"
                                class="flex-1 rounded-xl bg-amber-50 px-4 py-2
                                    text-sm font-semibold text-amber-700
                                    hover:bg-amber-100
                                    dark:bg-amber-950 dark:text-amber-300">
                            ✏️ Edit
                        </button>

                        <form method="POST"
                            action="{{ route('chapters.destroy', [
                                'subject' => $subject->slug,
                                'chapter' => $chapter->id
                            ]) }}"
                            class="flex-1"
                            onsubmit="return confirm('Are you sure you want to delete this chapter?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="w-full rounded-xl bg-red-50 px-4 py-2
                                        text-sm font-semibold text-red-600
                                        hover:bg-red-100
                                        dark:bg-red-950 dark:text-red-300">
                                🗑️ Delete
                            </button>
                        </form>
                    </div>

                    <!-- Edit Chapter Form -->
                    <form x-show="editing"
                        x-cloak
                        method="POST"
                        action="{{ route('chapters.update', [
                            'subject' => $subject->slug,
                            'chapter' => $chapter->id
                        ]) }}"
                        class="mt-4 space-y-3">

                        @csrf
                        @method('PUT')

                        <input type="text"
                            name="name"
                            value="{{ $chapter->name }}"
                            required
                            maxlength="255"
                            class="w-full rounded-xl border border-slate-200
                                    bg-white px-4 py-3 text-sm
                                    dark:border-slate-700
                                    dark:bg-slate-800 dark:text-white">

                        <div class="flex gap-2">
                            <button type="submit"
                                    class="flex-1 rounded-xl bg-indigo-600 px-4 py-2
                                        text-sm font-semibold text-white
                                        hover:bg-indigo-700">
                                Save Changes
                            </button>

                            <button type="button"
                                    @click="editing = false"
                                    class="rounded-xl bg-slate-100 px-4 py-2
                                        text-sm font-semibold text-slate-700
                                        dark:bg-slate-700 dark:text-white">
                                Cancel
                            </button>
                        </div>
                    </form>

                </div>

            @endforeach

        </div>


        <!-- Empty Search Result -->

        <div x-show="
                search.trim() !== '' &&
                !@js($chapters->pluck('name')->values()->all())
                    .some(chapter =>
                        chapter.toLocaleLowerCase()
                        .includes(search.trim().toLocaleLowerCase())
                    )
             "
             x-cloak
             class="mt-8 rounded-2xl border
                    border-dashed border-slate-300
                    bg-white px-6 py-14 text-center
                    dark:border-slate-700
                    dark:bg-slate-900">

            <div class="text-4xl">🔍</div>

            <h3 class="mt-4 text-lg font-bold">
                No chapters found
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Try searching with another keyword.
            </p>

        </div>


    </section>



    <!-- ================= FOOTER ================= -->

    <footer class="mt-20 border-t border-slate-200
                   pt-8 text-center
                   dark:border-slate-800">

        <p class="text-sm text-slate-500
                  dark:text-slate-400">

            © {{ date('Y') }} StudyNest.
            Learn smarter, every day.

        </p>

    </footer>


</main>

@endsection