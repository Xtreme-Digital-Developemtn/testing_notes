@extends('layouts.admin')
@section('title', $testNote->title)
@section('content')
    <div>
        <a href="{{ route('admin.testNotes.index') }}" class="text-primary hover:underline text-sm">&larr; العودة للملاحظات</a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg text-sm border border-green-200 dark:border-green-800">{{ session('success') }}</div>
    @endif

    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-8">
        <div class="flex items-center gap-3 mb-6">
            <h1 class="text-2xl font-bold">{{ $testNote->title }}</h1>
            @include('components.status-badge', ['status' => $testNote->status])
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                <span class="text-gray-500 dark:text-gray-400 text-xs">العميل</span>
                <p class="mt-1.5 text-sm font-medium">{{ $testNote->user->name }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                <span class="text-gray-500 dark:text-gray-400 text-xs">الأولوية</span>
                <div class="mt-1.5">@include('components.priority-badge', ['priority' => $testNote->priority])</div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                <span class="text-gray-500 dark:text-gray-400 text-xs">التاريخ</span>
                <p class="mt-1.5 text-sm font-medium">{{ $testNote->created_at->format('Y-m-d H:i') }}</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                <span class="text-gray-500 dark:text-gray-400 text-xs">المنصة</span>
                <p class="mt-1.5 text-sm font-medium">
                    @if($testNote->platform === 'web') ويب
                    @elseif($testNote->platform === 'mobile') موبايل
                    @else <span class="text-gray-400 dark:text-gray-500">-</span> @endif
                </p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                <span class="text-gray-500 dark:text-gray-400 text-xs">المرحلة</span>
                <p class="mt-1.5 text-sm font-medium">@if($testNote->phase) المرحلة {{ $testNote->phase }} @else <span class="text-gray-400 dark:text-gray-500">-</span> @endif</p>
            </div>
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                <span class="text-gray-500 dark:text-gray-400 text-xs">تقييم العميل</span>
                <div class="mt-1.5">
                    @if($testNote->status === 'solved')
                        @if($testNote->client_rating === 'yes')
                            <span class="inline-flex items-center gap-1.5 text-green-600 dark:text-green-400 text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                نعم تم الحل
                            </span>
                        @elseif($testNote->client_rating === 'no')
                            <span class="inline-flex items-center gap-1.5 text-red-600 dark:text-red-400 text-sm font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                لم يتم الحل
                            </span>
                        @else
                            <span class="text-gray-400 dark:text-gray-500 text-sm">لم يقم بالتقييم بعد</span>
                        @endif
                    @else
                        <span class="text-gray-400 dark:text-gray-500 text-sm">غير متاح</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">الوصف</h2>
            <p class="text-gray-700 dark:text-gray-300 text-sm leading-relaxed">{{ $testNote->description }}</p>
        </div>

        @if($testNote->image_path)
            @php $imageFile = $testNote->mediaFiles->where('type', 'image')->first(); @endphp
            <div class="mb-6">
                <h2 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">الصورة المرفقة</h2>
                <img src="{{ route('testNotes.media.inline', $imageFile?->id) }}" alt="صورة الملاحظة" class="max-w-md rounded-lg border border-gray-200 dark:border-gray-700">
                <a href="{{ route('testNotes.media.serve', $imageFile?->id) }}" class="inline-flex items-center gap-2 mt-2 bg-admin-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-admin-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    تحميل الصورة
                </a>
            </div>
        @endif

        @if($testNote->video_path)
            @php $videoFile = $testNote->mediaFiles->where('type', 'video')->first(); @endphp
            <div class="mb-6">
                <h2 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">الفيديو المرفق</h2>
                <video controls class="max-w-md rounded-lg border border-gray-200 dark:border-gray-700" preload="metadata">
                    <source src="{{ route('testNotes.media.inline', $videoFile?->id) }}" type="{{ $videoFile?->mimeType ?? 'video/mp4' }}">
                    المتصفح لا يدعم عرض الفيديو
                </video>
                <a href="{{ route('testNotes.media.serve', $videoFile?->id) }}" class="inline-flex items-center gap-2 mt-2 bg-admin-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-admin-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    تحميل الفيديو
                </a>
            </div>
        @endif

        @php $documentFiles = $testNote->mediaFiles->where('type', 'document'); @endphp
        @if($documentFiles->isNotEmpty())
            <div class="mb-6">
                <h2 class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">الملفات المرفقة (PDF)</h2>
                <div class="space-y-3">
                    @foreach($documentFiles as $doc)
                        <div class="flex items-center gap-3 bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
                            <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate">{{ $doc->original_name }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ round($doc->size / 1024, 1) }} KB</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('testNotes.media.inline', $doc->id) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-blue-500 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-blue-600 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    عرض
                                </a>
                                <a href="{{ route('testNotes.media.serve', $doc->id) }}" class="inline-flex items-center gap-1.5 bg-admin-500 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-admin-700 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    تحميل
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
            <h2 class="text-lg font-bold mb-4">تغيير الحالة</h2>
            @if($testNote->status === 'rejected' && $testNote->reject_reason)
                <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg px-4 py-3 text-sm text-red-700 dark:text-red-300 mb-4">
                    <span class="font-semibold">سبب الرفض:</span> {{ $testNote->reject_reason }}
                </div>
            @endif
            <form method="POST" action="{{ route('admin.testNotes.updateStatus', $testNote->id) }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <div class="flex flex-wrap items-center gap-4">
                    <select name="status" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                        <option value="not_started" {{ $testNote->status == 'not_started' ? 'selected' : '' }}>لم تبدأ</option>
                        <option value="in_progress" {{ $testNote->status == 'in_progress' ? 'selected' : '' }}>قيد التنفيذ</option>
                        <option value="solved" {{ $testNote->status == 'solved' ? 'selected' : '' }}>تم الحل</option>
                        <option value="rejected" {{ $testNote->status == 'rejected' ? 'selected' : '' }}>مرفوض</option>
                    </select>
                    <button type="submit" class="bg-admin-500 text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-admin-700 transition-colors">تحديث الحالة</button>
                </div>
                <div>
                    <label class="block text-gray-500 dark:text-gray-400 text-xs mb-1.5">سبب الرفض (اختياري - يُرسل للعميل عند رفض الملاحظة)</label>
                    <input type="text" name="reason" value="{{ $testNote->reject_reason }}" placeholder="اكتب سبب الرفض هنا..."
                        class="w-full max-w-lg bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
                    @error('reason')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </form>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
            <h2 class="text-lg font-bold mb-2">نقل الملاحظة</h2>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">لو كانت هذه الملاحظة في الحقيقة طلب جديد، انقلها إلى الطلبات. ستختفي من ملاحظات الاختبار وتبقى بالمرفقات والتعليقات كما هي.</p>
            <form method="POST" action="{{ route('admin.testNotes.transfer', $testNote->id) }}" onsubmit="return confirm('هل أنت متأكد من نقل هذه الملاحظة إلى الطلبات؟ ستختفي من ملاحظات الاختبار.')">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 bg-admin-500 text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-admin-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                    نقل إلى الطلبات
                </button>
            </form>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
            <h2 class="text-lg font-bold mb-4">إرسال رسالة</h2>
            <a href="{{ route('admin.messages.create', ['user_id' => $testNote->user_id]) }}" class="inline-flex items-center gap-2 bg-green-600 text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                إرسال رسالة للعميل
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-8">
        <h2 class="text-lg font-bold mb-4">التعليقات والردود</h2>

        @if($testNote->replies->isEmpty())
            <p class="text-gray-400 dark:text-gray-500 text-sm mb-6">لا توجد تعليقات بعد</p>
        @else
            <div class="space-y-4 mb-6">
                @foreach($testNote->replies as $reply)
                    @php $isAdmin = $reply->admin_id !== null; @endphp
                    <div class="flex gap-3 {{ $isAdmin ? 'flex-row-reverse' : '' }}">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold shrink-0 {{ $isAdmin ? 'bg-admin-500 text-white' : 'bg-primary text-white' }}">
                            {{ $isAdmin ? 'م' : 'ع' }}
                        </div>
                        <div class="flex-1 {{ $isAdmin ? 'text-right' : '' }}">
                            <div class="inline-block bg-gray-50 dark:bg-gray-800 rounded-xl px-4 py-3 max-w-lg {{ $isAdmin ? 'rounded-tr-sm' : 'rounded-tl-sm' }}">
                                <p class="text-xs font-semibold mb-1 {{ $isAdmin ? 'text-admin-500' : 'text-primary' }}">
                                    {{ $isAdmin ? $reply->admin->name : $reply->user->name }}
                                </p>
                                <p class="text-gray-700 dark:text-gray-300 text-sm">{{ $reply->body }}</p>
                                @if($reply->image_path)
                                    <a href="{{ route('testNotes.reply.image', $reply->id) }}" target="_blank" class="block mt-2">
                                        <img src="{{ route('testNotes.reply.image', $reply->id) }}" alt="صورة التعليق" class="max-w-full max-h-60 rounded-lg border border-gray-200 dark:border-gray-700">
                                    </a>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1 {{ $isAdmin ? 'text-right' : '' }}">{{ $reply->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.testNotes.reply', $testNote->id) }}" enctype="multipart/form-data" class="border-t border-gray-200 dark:border-gray-700 pt-4">
            @csrf
            <textarea name="body" rows="2" placeholder="اكتب رداً هنا..." required class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-primary focus:border-transparent resize-none"></textarea>
            @error('body')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <div class="mt-3">
                <label class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 cursor-pointer hover:text-admin-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <input type="file" name="image" accept="image/*" class="hidden">
                    <span>إرفاق صورة (اختياري)</span>
                </label>
                @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex justify-end mt-3">
                <button type="submit" class="bg-admin-500 text-white px-5 py-2.5 rounded-lg text-sm font-medium hover:bg-admin-700 transition-colors">إرسال الرد</button>
            </div>
        </form>
    </div>
@endsection
