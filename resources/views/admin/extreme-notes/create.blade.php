@extends('layouts.admin')
@section('title', 'ملاحظة من اكستريم جديدة')
@section('content')
    <div>
        <a href="{{ route('admin.extremeNotes.index') }}" class="text-primary hover:underline text-sm">&larr; العودة للملاحظات</a>
    </div>

    <div class="max-w-2xl mx-auto text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-admin-500/10 text-admin-500 mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        </div>
        <h1 class="text-2xl font-bold mb-2">إضافة ملاحظة من اكستريم</h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">املأ بيانات الملاحظة — ستظهر للعميل المحدد ويمكنه التعليق عليها</p>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-8 max-w-2xl mx-auto">
        <form method="POST" action="{{ route('admin.extremeNotes.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    العميل (الذي ستظهر له الملاحظة)
                </label>
                <select name="user_id" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-admin-500 focus:border-transparent @error('user_id') border-red-500 @enderror">
                    <option value="">اختر العميل</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id', $selectedUserId) == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
                @error('user_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    عنوان الملاحظة
                </label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="مثال: تحديثات جديدة في المنصة"
                    class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-admin-500 focus:border-transparent placeholder-gray-400 @error('title') border-red-500 @enderror">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    الوصف
                </label>
                <textarea name="description" rows="5" placeholder="اشرح تفاصيل الملاحظة بوضوح..."
                    class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-admin-500 focus:border-transparent placeholder-gray-400 resize-none @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    الأولوية
                </label>
                <div class="grid grid-cols-3 gap-3">
                    @php $priorities = ['low' => 'منخفضة', 'medium' => 'متوسطة', 'high' => 'عالية']; @endphp
                    @foreach($priorities as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="priority" value="{{ $value }}" class="peer sr-only" {{ old('priority', 'medium') == $value ? 'checked' : '' }}>
                            <span class="flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-lg border text-sm font-medium transition-all peer-checked:ring-2
                                {{ $value == 'low' ? 'border-green-300 dark:border-green-700 text-green-700 dark:text-green-300 peer-checked:bg-green-600 peer-checked:text-white peer-checked:border-green-600 peer-checked:ring-green-500/30' : '' }}
                                {{ $value == 'medium' ? 'border-yellow-300 dark:border-yellow-700 text-yellow-700 dark:text-yellow-300 peer-checked:bg-yellow-500 peer-checked:text-white peer-checked:border-yellow-500 peer-checked:ring-yellow-400/30' : '' }}
                                {{ $value == 'high' ? 'border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 peer-checked:bg-red-600 peer-checked:text-white peer-checked:border-red-600 peer-checked:ring-red-500/30' : '' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('priority')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    المنصة المستهدفة
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="platform" value="web" class="peer sr-only" {{ old('platform', 'web') == 'web' ? 'checked' : '' }}>
                        <span class="flex items-center justify-center gap-2 px-4 py-3 rounded-lg border text-sm font-medium transition-all peer-checked:ring-2 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:bg-admin-500 peer-checked:text-white peer-checked:border-admin-500 peer-checked:ring-admin-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            ويب
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="platform" value="mobile" class="peer sr-only" {{ old('platform', 'web') == 'mobile' ? 'checked' : '' }}>
                        <span class="flex items-center justify-center gap-2 px-4 py-3 rounded-lg border text-sm font-medium transition-all peer-checked:ring-2 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:bg-admin-500 peer-checked:text-white peer-checked:border-admin-500 peer-checked:ring-admin-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            موبايل
                        </span>
                    </label>
                </div>
                @error('platform')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                    المرحلة
                </label>
                <div class="grid grid-cols-5 gap-2">
                    @foreach(range(1, 5) as $ph)
                        <label class="cursor-pointer">
                            <input type="radio" name="phase" value="{{ $ph }}" class="peer sr-only" {{ old('phase', '1') == $ph ? 'checked' : '' }}>
                            <span class="flex items-center justify-center w-full py-3 rounded-lg border text-sm font-bold transition-all peer-checked:ring-2 border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 peer-checked:bg-admin-500 peer-checked:text-white peer-checked:border-admin-500 peer-checked:ring-admin-500/30">المرحلة {{ $ph }}</span>
                        </label>
                    @endforeach
                </div>
                @error('phase')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    المرفقات (اختياري)
                </label>
                <div class="space-y-3">
                    <label class="block cursor-pointer">
                        <input type="file" name="image" accept="image/jpg,image/jpeg,image/png" class="sr-only file-input" data-label="صورة">
                        <span class="flex items-center gap-3 bg-gray-50 dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-700 hover:border-admin-500 dark:hover:border-admin-500 rounded-lg px-4 py-3.5 transition-colors">
                            <svg class="w-6 h-6 text-admin-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="flex-1 min-w-0">
                                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 file-name">صورة (jpg, png — حد أقصى 5MB)</span>
                                <span class="block text-xs text-gray-400 dark:text-gray-500 mt-0.5">اضغط لاختيار صورة للملاحظة</span>
                            </span>
                        </span>
                    </label>
                    @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror

                    <label class="block cursor-pointer">
                        <input type="file" name="video" accept="video/mp4,video/quicktime" class="sr-only file-input" data-label="فيديو">
                        <span class="flex items-center gap-3 bg-gray-50 dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-700 hover:border-admin-500 dark:hover:border-admin-500 rounded-lg px-4 py-3.5 transition-colors">
                            <svg class="w-6 h-6 text-admin-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span class="flex-1 min-w-0">
                                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 file-name">فيديو (mp4, mov — حد أقصى 50MB)</span>
                                <span class="block text-xs text-gray-400 dark:text-gray-500 mt-0.5">اضغط لاختيار فيديو يوضح الملاحظة</span>
                            </span>
                        </span>
                    </label>
                    @error('video')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror

                    <label class="block cursor-pointer">
                        <input type="file" name="document" accept="application/pdf" class="sr-only file-input" data-label="مستند">
                        <span class="flex items-center gap-3 bg-gray-50 dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-700 hover:border-admin-500 dark:hover:border-admin-500 rounded-lg px-4 py-3.5 transition-colors">
                            <svg class="w-6 h-6 text-admin-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span class="flex-1 min-w-0">
                                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 file-name">مستند PDF (حد أقصى 20MB)</span>
                                <span class="block text-xs text-gray-400 dark:text-gray-500 mt-0.5">اضغط لإرفاق ملف PDF إن وجد</span>
                            </span>
                        </span>
                    </label>
                    @error('document')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-admin-500 text-white px-6 py-3 rounded-xl hover:bg-admin-700 text-sm font-semibold transition-colors shadow-sm shadow-admin-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    إضافة الملاحظة
                </button>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('.file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                var fileName = this.files.length ? this.files[0].name : null;
                var label = this.closest('label').querySelector('.file-name');
                label.textContent = fileName || label.getAttribute('data-original');
            });
        });
        document.querySelectorAll('.file-name').forEach(function (label) {
            label.setAttribute('data-original', label.textContent);
        });
    </script>
@endsection
