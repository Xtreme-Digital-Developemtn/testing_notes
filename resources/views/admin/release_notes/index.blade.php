@extends('layouts.admin')
@section('title', 'التحديثات الجديدة')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">التحديثات الجديدة</h1>
        <a href="{{ route('admin.releaseNotes.create') }}" class="inline-flex items-center gap-2 bg-admin-500 text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-admin-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            إضافة تحديث جديد
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg text-sm border border-green-200 dark:border-green-800 mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800">
        @if($releaseNotes->isEmpty())
            <p class="p-8 text-gray-400 dark:text-gray-500 text-sm text-center">لا توجد تحديثات بعد</p>
        @else
            <div class="divide-y divide-gray-100 dark:divide-gray-800">
                @foreach($releaseNotes as $note)
                    <div class="p-5 flex items-center gap-5">
                        <div class="w-24 h-16 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 shrink-0 bg-gray-50 dark:bg-gray-800">
                            @if($note->image_path)
                                <img src="{{ route('releaseNotes.image', $note->id) }}" alt="{{ $note->title }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $note->is_active ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400' }}">
                                    {{ $note->is_active ? 'منشور' : 'مخفي' }}
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-admin-50 dark:bg-gray-800 text-admin-600 dark:text-admin-400">الإصدار {{ $note->version }}</span>
                                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $note->created_at->format('Y-m-d') }}</span>
                            </div>
                            <h3 class="font-semibold text-sm truncate">{{ $note->title }}</h3>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('admin.releaseNotes.edit', $note->id) }}" class="inline-flex items-center gap-1.5 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                تعديل
                            </a>
                            <form method="POST" action="{{ route('admin.releaseNotes.destroy', $note->id) }}" onsubmit="return confirm('هل أنت متأكد من حذف هذا التحديث؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 px-3 py-2 rounded-lg text-sm font-medium hover:bg-red-100 dark:hover:bg-red-900/40 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    حذف
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
