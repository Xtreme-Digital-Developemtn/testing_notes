@extends('layouts.client')
@section('title', 'التحديثات الجديدة')
@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary/10 text-primary mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1m-16 0H3m14.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <h1 class="text-3xl font-bold mb-2">التحديثات الجديدة</h1>
            <p class="text-gray-500 dark:text-gray-400 text-sm">تابع كل ما هو جديد في النظام من مزايا وتحسينات</p>
        </div>

        @if($releaseNotes->isEmpty())
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-10 text-center text-gray-400 dark:text-gray-500 text-sm">لا توجد تحديثات بعد</div>
        @else
            <div class="relative">
                <div class="absolute right-[11px] top-2 bottom-2 w-px bg-gray-200 dark:bg-gray-700"></div>
                <div class="space-y-8">
                    @foreach($releaseNotes as $note)
                        <div class="relative pr-10">
                            <span class="absolute right-0 top-7 w-[23px] h-[23px] -translate-x-0.5 rounded-full bg-primary border-4 border-primary/25"></span>
                            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                                <div class="p-6 sm:p-7">
                                    <div class="flex flex-wrap items-center gap-3 mb-3">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-primary text-white">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                            الإصدار {{ $note->version }}
                                        </span>
                                        <span class="text-xs text-gray-400 dark:text-gray-500">
                                            <svg class="w-3.5 h-3.5 inline -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            {{ $note->created_at->format('Y - m - d') }}
                                        </span>
                                    </div>
                                    <h2 class="text-xl font-bold mb-3">{{ $note->title }}</h2>
                                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed whitespace-pre-line">{{ $note->description }}</p>
                                </div>
                                @if($note->image_path)
                                    <div class="border-t border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/40 p-2">
                                        <img src="{{ route('releaseNotes.image', $note->id) }}" alt="{{ $note->title }}" class="w-full h-auto rounded-lg">
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
