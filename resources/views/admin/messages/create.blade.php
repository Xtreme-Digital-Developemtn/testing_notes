@extends('layouts.admin')
@section('title', 'إرسال رسالة')
@section('content')
    <div class="max-w-2xl mx-auto text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-admin-500/10 text-admin-500 mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <h1 class="text-2xl font-bold mb-2">إرسال رسالة للعميل</h1>
        <p class="text-gray-500 dark:text-gray-400 text-sm mb-8">اكتب رسالتك وأرفق الملفات إن وجدت — سيصل إشعار إلى بريد العميل</p>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-8 max-w-2xl mx-auto">
        <form method="POST" action="{{ route('admin.messages.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    العميل المستلم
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
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    الطلب المرتبط (اختياري)
                </label>
                <select id="request_id" name="request_id" class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-admin-500 focus:border-transparent">
                    <option value="">اختر العميل أولاً لعرض طلباته</option>
                    @foreach($requests as $req)
                        <option value="{{ $req->id }}" data-user-id="{{ $req->user_id }}" {{ old('request_id', $selectedRequestId) == $req->id ? 'selected' : '' }}>{{ $req->title }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">تظهر فقط الطلبات التابعة للعميل المحدد</p>
            </div>

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    نص الرسالة
                </label>
                <textarea name="body" rows="5" placeholder="اكتب رسالتك هنا..."
                    class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-admin-500 focus:border-transparent placeholder-gray-400 resize-none @error('body') border-red-500 @enderror">{{ old('body') }}</textarea>
                @error('body')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-center gap-2 text-gray-700 dark:text-gray-300 mb-1.5 text-sm font-semibold">
                    <svg class="w-4 h-4 text-admin-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 5.172a4.5 4.5 0 010 6.374L8.828 17.72a4.5 4.5 0 01-6.374-6.374l6.364-6.364a3 3 0 014.243 4.243L6.697 15.69a1.5 1.5 0 01-2.122-2.122l6.364-6.364"/></svg>
                    المرفقات (اختياري)
                </label>
                <label class="block cursor-pointer">
                    <input type="file" name="files[]" multiple class="sr-only file-input">
                    <span class="flex items-center gap-3 bg-gray-50 dark:bg-gray-800 border-2 border-dashed border-gray-300 dark:border-gray-700 hover:border-admin-500 dark:hover:border-admin-500 rounded-lg px-4 py-3.5 transition-colors">
                        <svg class="w-6 h-6 text-admin-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span class="flex-1 min-w-0">
                            <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 file-name">اختر ملفات — صور، فيديو، PDF، أو أي نوع آخر</span>
                            <span class="block text-xs text-gray-400 dark:text-gray-500 mt-0.5">حتى 5 ملفات، الحد الأقصى 64MB للملف</span>
                        </span>
                    </span>
                </label>
                @error('files')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                @error('files.*')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-admin-500 text-white px-6 py-3 rounded-xl hover:bg-admin-700 text-sm font-semibold transition-colors shadow-sm shadow-admin-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    إرسال الرسالة
                </button>
            </div>
        </form>
    </div>

    <script>
        // فلترة قائمة الطلبات: تظهر فقط طلبات العميل المحدد
        (function () {
            var userSelect = document.querySelector('select[name="user_id"]');
            var requestSelect = document.getElementById('request_id');
            if (!userSelect || !requestSelect) return;

            var placeholder = requestSelect.querySelector('option[value=""]');
            var allOptions = Array.prototype.filter.call(requestSelect.options, function (o) {
                return o.value !== '';
            });
            var oldSelected = '{{ old('request_id', $selectedRequestId) }}';

            function filterRequests() {
                var userId = userSelect.value;
                var current = requestSelect.value;
                var found = false;

                allOptions.forEach(function (opt) {
                    var match = userId !== '' && opt.getAttribute('data-user-id') === userId;
                    opt.hidden = !match;
                    opt.disabled = !match;
                    if (match && opt.value === current) found = true;
                });

                if (userId === '') {
                    placeholder.textContent = 'اختر العميل أولاً لعرض طلباته';
                } else {
                    placeholder.textContent = 'بدون طلب';
                }

                if (!found) requestSelect.value = '';
            }

            userSelect.addEventListener('change', filterRequests);
            filterRequests();

            // لو في قيمة محفوظة من validation، نرجعها بعد الفلترة
            if (oldSelected) {
                requestSelect.value = oldSelected;
                filterRequests();
            }
        })();

        document.querySelectorAll('.file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                var label = this.closest('label').querySelector('.file-name');
                var names = Array.prototype.map.call(this.files, function (f) { return f.name; });
                label.textContent = names.length ? names.join('، ') : 'اختر ملفات — صور، فيديو، PDF، أو أي نوع آخر';
            });
        });
    </script>
@endsection
