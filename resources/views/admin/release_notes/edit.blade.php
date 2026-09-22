@extends('layouts.admin')
@section('title', 'تعديل التحديث')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">تعديل التحديث</h1>
        <a href="{{ route('admin.releaseNotes.index') }}" class="text-admin-500 hover:underline text-sm">&larr; العودة للتحديثات</a>
    </div>

    <form method="POST" action="{{ route('admin.releaseNotes.update', $note->id) }}" enctype="multipart/form-data" class="max-w-2xl">
        @csrf
        @method('PUT')
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">الإصدار</label>
                    <input type="text" name="version" value="{{ old('version', $note->version) }}" placeholder="مثال: 1.1"
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-sm focus:border-admin-500 focus:ring-1 focus:ring-admin-500 dark:text-white @error('version') border-red-500 @enderror">
                    @error('version')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">عنوان التحديث</label>
                    <input type="text" name="title" value="{{ old('title', $note->title) }}"
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-sm focus:border-admin-500 focus:ring-1 focus:ring-admin-500 dark:text-white @error('title') border-red-500 @enderror">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">الوصف</label>
                <textarea name="description" rows="6"
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-sm focus:border-admin-500 focus:ring-1 focus:ring-admin-500 dark:text-white resize-none @error('description') border-red-500 @enderror">{{ old('description', $note->description) }}</textarea>
                @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">الصورة التوضيحية الحالية</label>
                @if($note->image_path)
                    <img src="{{ route('releaseNotes.image', $note->id) }}" alt="{{ $note->title }}" class="h-32 rounded-lg border border-gray-200 dark:border-gray-700 mb-3">
                @else
                    <p class="text-xs text-gray-400 dark:text-gray-500 mb-3">لا توجد صورة مرفقة</p>
                @endif
                <input type="file" name="image" accept="image/*"
                    class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-admin-50 file:text-admin-700 hover:file:bg-admin-100 dark:file:bg-gray-700 dark:file:text-gray-300">
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">JPG, PNG, SVG, WEBP - الحد الأقصى 5MB (اختياري للاستبدال)</p>
                @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="w-4 h-4 rounded border-gray-300 text-admin-500 focus:ring-admin-500" {{ $note->is_active ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700 dark:text-gray-300">نشط (ظاهر للعملاء)</span>
                </label>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="px-6 py-2.5 bg-admin-500 text-white rounded-lg hover:bg-admin-700 text-sm font-semibold transition">
                حفظ التغييرات
            </button>
        </div>
    </form>
@endsection
