@extends('layouts.app')

@section('title', $chapterName . ' | StudyNest')

@section('content')


<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">

    <!-- Chapter Header -->

    <div class="mt-7 flex flex-wrap items-center
                justify-between gap-5">

        <div>

            <span class="inline-block rounded-full
                         bg-indigo-100 px-4 py-1.5
                         text-xs font-semibold text-indigo-700
                         dark:bg-indigo-950
                         dark:text-indigo-300">

                📚 BCS Preparation

            </span>

            <h1 class="mt-4 text-3xl font-bold
                       tracking-tight sm:text-4xl">

                {{ $chapterName }}

            </h1>

            <p class="mt-3 text-sm text-slate-500
                      dark:text-slate-400">

                Read, organize and revise your bilingual study notes.

            </p>

        </div>


        <!-- Header Actions -->

        <div
            class="no-print flex flex-wrap gap-2"
            x-data="{ bookmarked: false }"
        >
            <!-- Bookmark -->

            <button
                type="button"
                @click="bookmarked = !bookmarked"
                class="rounded-xl border border-slate-200
                    bg-white px-4 py-2.5
                    dark:border-slate-700
                    dark:bg-slate-900"
            >

                <span x-show="!bookmarked">
                    ☆ Bookmark
                </span>

                <span x-show="bookmarked" x-cloak>
                    ★ Bookmarked
                </span>

            </button>

            <!-- Print -->

            <button
                type="button"
                @click="window.print()"
                class="rounded-xl bg-indigo-600
                    px-5 py-2.5 font-semibold
                    text-white hover:bg-indigo-700"
            >
                🖨 Print
            </button>

        </div>

    </div>


    <!-- Success Message -->

    @if(session('success'))

        <div class="no-print mt-7 rounded-2xl
                    border border-green-200
                    bg-green-50 p-4
                    text-sm font-medium text-green-700">

            ✅ {{ session('success') }}

        </div>

    @endif


    <!-- Error Message -->

    @if($errors->any())

        <div class="no-print mt-7 rounded-2xl
                    border border-red-200
                    bg-red-50 p-4 text-red-700">

            {{ $errors->first() }}

        </div>

    @endif


    <!-- Notes Section -->

    <div class="mt-9 grid gap-6 lg:grid-cols-2">


        <!-- ========================= -->
        <!-- BANGLA NOTE -->
        <!-- ========================= -->

        <section
            x-data="{
                editing: {{ old('edit_language') === 'bn' ? 'true' : 'false' }},
                saving: false
            }"

            class="note-card overflow-hidden rounded-3xl
                   border border-slate-200 bg-white
                   shadow-sm
                   dark:border-slate-800
                   dark:bg-slate-900">


            <!-- Bangla Header -->

            <div class="flex items-center justify-between
                        border-b border-slate-200
                        bg-gradient-to-r
                        from-indigo-50 to-white
                        p-5
                        dark:border-slate-800
                        dark:from-indigo-950
                        dark:to-slate-900">

                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12
                                items-center justify-center
                                rounded-2xl bg-indigo-100
                                text-2xl
                                dark:bg-indigo-900">

                        🇧🇩

                    </div>

                    <div>

                        <h2 class="text-lg font-bold">
                            বাংলা নোট
                        </h2>

                        <p class="mt-1 text-xs text-slate-500
                                  dark:text-slate-400">

                            Bengali Study Notes

                        </p>

                    </div>

                </div>


                <!-- Edit Button -->

                <button
                    type="button"
                    x-show="!editing"
                    @click="editing = true"
                    class="no-print rounded-xl
                           bg-indigo-600 px-4 py-2.5
                           text-sm font-semibold text-white
                           hover:bg-indigo-700">

                    ✏️ Edit

                </button>

            </div>


            <!-- Bangla Body -->

            <div class="p-5 sm:p-6">


                <!-- Read Mode -->

                <div x-show="!editing">

                    @if(filled($note->bangla_note))

                        <div class="note-content min-h-64 ...">
                            {!! clean($note->bangla_note) !!}
                        </div>

                    @else

                        <div class="flex min-h-64
                                    flex-col items-center
                                    justify-center
                                    rounded-2xl bg-slate-50
                                    p-8 text-center
                                    dark:bg-slate-950">

                            <div class="text-5xl">
                                📝
                            </div>

                            <h3 class="mt-4 font-bold">
                                কোনো বাংলা নোট নেই
                            </h3>

                            <p class="mt-2 text-sm
                                      text-slate-500">

                                Edit বাটনে ক্লিক করে
                                বাংলা নোট লিখুন।

                            </p>

                        </div>

                    @endif

                </div>


                <!-- Edit Mode -->

                <form
                    x-show="editing"
                    x-cloak
                    method="POST"
                    @submit="
                        tinymce.triggerSave();
                        saving = true;
                    "

                    action="{{ route('chapters.save', [
                        'subject' => $subjectSlug,
                        'chapter' => $chapterIndex
                    ]) }}">

                    @csrf

                    <input
                        type="hidden"
                        name="edit_language"
                        value="bn">


                    <textarea
                        id="bangla-editor"
                        name="note_content"
                        rows="16"
                        placeholder="এখানে আপনার বাংলা নোট লিখুন..."
                        class="note-editor rounded-2xl
                               border border-slate-200
                               bg-slate-50 p-5
                               text-base leading-8
                               focus:border-indigo-500
                               dark:border-slate-700
                               dark:bg-slate-950">{{ old('edit_language') === 'bn' ? old('note_content') : $note->bangla_note }}</textarea>


                    <!-- Editor Actions -->

                    <div class="no-print mt-5 flex
                                flex-wrap gap-3">

                        <button
                            type="submit"
                            :disabled="saving"
                            class="rounded-xl bg-indigo-600
                                   px-5 py-3
                                   text-sm font-semibold
                                   text-white
                                   hover:bg-indigo-700
                                   disabled:opacity-60">

                            <span x-show="!saving">
                                💾 Save Bangla
                            </span>

                            <span x-show="saving" x-cloak>
                                Saving...
                            </span>

                        </button>


                        <button
                            type="button"
                            @click="editing = false"
                            class="rounded-xl
                                   bg-slate-200 px-5 py-3
                                   text-sm font-semibold
                                   text-slate-700
                                   dark:bg-slate-700
                                   dark:text-white">

                            Cancel

                        </button>

                    </div>

                </form>

            </div>

        </section>



        <!-- ========================= -->
        <!-- ENGLISH NOTE -->
        <!-- ========================= -->

        <section
            x-data="{
                editing: {{ old('edit_language') === 'en' ? 'true' : 'false' }},
                saving: false
            }"

            class="note-card overflow-hidden rounded-3xl
                   border border-slate-200 bg-white
                   shadow-sm
                   dark:border-slate-800
                   dark:bg-slate-900">


            <!-- English Header -->

            <div class="flex items-center justify-between
                        border-b border-slate-200
                        bg-gradient-to-r
                        from-emerald-50 to-white
                        p-5
                        dark:border-slate-800
                        dark:from-emerald-950
                        dark:to-slate-900">

                <div class="flex items-center gap-3">

                    <div class="flex h-12 w-12
                                items-center justify-center
                                rounded-2xl bg-emerald-100
                                text-2xl
                                dark:bg-emerald-900">

                        🇬🇧

                    </div>

                    <div>

                        <h2 class="text-lg font-bold">
                            English Note
                        </h2>

                        <p class="mt-1 text-xs
                                  text-slate-500
                                  dark:text-slate-400">

                            English Study Notes

                        </p>

                    </div>

                </div>


                <!-- Edit Button -->

                <button
                    type="button"
                    x-show="!editing"
                    @click="editing = true"
                    class="no-print rounded-xl
                           bg-emerald-600
                           px-4 py-2.5
                           text-sm font-semibold
                           text-white
                           hover:bg-emerald-700">

                    ✏️ Edit

                </button>

            </div>


            <!-- English Body -->

            <div class="p-5 sm:p-6">


                <!-- Read Mode -->

                <div x-show="!editing">

                    @if(filled($note->english_note))

                        <div class="note-content english-note ...">
                            {!! clean($note->english_note) !!}
                        </div>

                    @else

                        <div class="flex min-h-64
                                    flex-col items-center
                                    justify-center
                                    rounded-2xl bg-slate-50
                                    p-8 text-center
                                    dark:bg-slate-950">

                            <div class="text-5xl">
                                📖
                            </div>

                            <h3 class="mt-4 font-bold">
                                No English Notes Yet
                            </h3>

                            <p class="mt-2 text-sm
                                      text-slate-500">

                                Click Edit to add
                                your English notes.

                            </p>

                        </div>

                    @endif

                </div>


                <!-- Edit Mode -->

                <form
                    x-show="editing"
                    x-cloak
                    method="POST"
                    @submit="
                        tinymce.triggerSave();
                        saving = true;
                    "

                    action="{{ route('chapters.save', [
                        'subject' => $subjectSlug,
                        'chapter' => $chapterIndex
                    ]) }}">

                    @csrf

                    <input
                        type="hidden"
                        name="edit_language"
                        value="en">


                    <textarea
                        id="english-editor"
                        name="note_content"
                        rows="16"
                        placeholder="Write your English notes here..."
                        class="note-editor rounded-2xl
                               border border-slate-200
                               bg-slate-50 p-5
                               text-base leading-8
                               focus:border-emerald-500
                               dark:border-slate-700
                               dark:bg-slate-950">{{ old('edit_language') === 'en' ? old('note_content') : $note->english_note }}</textarea>


                    <!-- Editor Actions -->

                    <div class="no-print mt-5 flex
                                flex-wrap gap-3">

                        <button
                            type="submit"
                            :disabled="saving"
                            class="rounded-xl bg-emerald-600
                                   px-5 py-3
                                   text-sm font-semibold
                                   text-white
                                   hover:bg-emerald-700
                                   disabled:opacity-60">

                            <span x-show="!saving">
                                💾 Save English
                            </span>

                            <span x-show="saving" x-cloak>
                                Saving...
                            </span>

                        </button>


                        <button
                            type="button"
                            @click="editing = false"
                            class="rounded-xl
                                   bg-slate-200 px-5 py-3
                                   text-sm font-semibold
                                   text-slate-700
                                   dark:bg-slate-700
                                   dark:text-white">

                            Cancel

                        </button>

                    </div>

                </form>

            </div>

        </section>

    </div>



    <!-- Study Tip -->

    <div class="mt-10 rounded-2xl
                border border-indigo-100
                bg-indigo-50 p-6
                dark:border-indigo-900
                dark:bg-indigo-950">

        <div class="flex items-start gap-3">

            <div class="text-2xl">
                💡
            </div>

            <div>

                <h3 class="font-bold
                           text-indigo-800
                           dark:text-indigo-200">

                    Study Tip

                </h3>

                <p class="mt-2 text-sm
                          leading-7 text-indigo-700
                          dark:text-indigo-300">

                    Write concise notes, highlight important
                    facts and revise regularly for your
                    BCS Preliminary and Written examinations.

                </p>

            </div>

        </div>

    </div>



    <!-- Footer -->

    <footer class="mt-12 border-t
                   border-slate-200 py-7
                   text-center
                   dark:border-slate-800">

        <h3 class="text-lg font-bold">

            Study<span class="text-indigo-600">Nest</span>

        </h3>

        <p class="mt-2 text-xs
                  text-slate-500">

            Your knowledge. Your space. Your growth.

        </p>

    </footer>


</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof tinymce === 'undefined') {
        console.error('TinyMCE not loaded');
        return;
    }

    tinymce.init({
        selector: '#bangla-editor, #english-editor',

        license_key: 'gpl',

        height: 450,
        menubar: true,

        plugins: 'lists link image table code charmap visualblocks wordcount',

        toolbar:
            'undo redo | blocks fontfamily fontsize | ' +
            'bold italic underline strikethrough | ' +
            'forecolor backcolor | ' +
            'alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist | ' +
            'superscript subscript | ' +
            'link image table | removeformat code',

        branding: false,
        promotion: false,

        content_style:
            'body { font-family: Arial, sans-serif; font-size: 16px; line-height: 1.8; }',

        setup: function (editor) {
            editor.on('change keyup', function () {
                editor.save();
            });
        },

        images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {

            const xhr = new XMLHttpRequest();

            xhr.open('POST', '{{ route("notes.images.upload") }}');

            xhr.setRequestHeader(
                'X-CSRF-TOKEN',
                document.querySelector('meta[name="csrf-token"]').content
            );

            xhr.upload.onprogress = (event) => {
                if (event.lengthComputable) {
                    progress(event.loaded / event.total * 100);
                }
            };

            xhr.onload = () => {
                if (xhr.status < 200 || xhr.status >= 300) {
                    reject('Image upload failed: ' + xhr.status);
                    return;
                }

                const json = JSON.parse(xhr.responseText);

                if (!json.location) {
                    reject('Image URL not returned');
                    return;
                }

                resolve(json.location);
            };

            xhr.onerror = () => reject('Image upload failed');

            const formData = new FormData();

            formData.append('file', blobInfo.blob(), blobInfo.filename());

            xhr.send(formData);
        })
    });

});
</script>
@endsection