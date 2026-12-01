@extends('layouts.admin')
@section('title', 'ملاحظات الاختبار')
@section('content')
    <h1 class="text-2xl font-bold">جميع ملاحظات الاختبار</h1>

    <form method="GET" class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <input type="text" name="search" placeholder="بحث..." value="{{ request('search') }}" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-transparent">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
            <select name="user_id" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                <option value="">كل العملاء</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
            <select name="admin_id" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                <option value="">كل من حل الملاحظات</option>
                @foreach($admins as $admin)
                    <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                @endforeach
            </select>
            <select name="priority" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                <option value="">كل الأولويات</option>
                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>منخفضة</option>
                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>متوسطة</option>
                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>عالية</option>
            </select>
            <select name="platform" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                <option value="">كل المنصات</option>
                <option value="web" {{ request('platform') == 'web' ? 'selected' : '' }}>ويب</option>
                <option value="mobile" {{ request('platform') == 'mobile' ? 'selected' : '' }}>موبايل</option>
            </select>
            <select name="phase" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                <option value="">كل المراحل</option>
                @foreach(range(1, 5) as $ph)
                    <option value="{{ $ph }}" {{ request('phase') == $ph ? 'selected' : '' }}>المرحلة {{ $ph }}</option>
                @endforeach
            </select>
            <select name="status" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                <option value="">كل الحالات</option>
                <option value="not_started" {{ request('status') == 'not_started' ? 'selected' : '' }}>لم تبدأ</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>قيد التنفيذ</option>
                <option value="solved" {{ request('status') == 'solved' ? 'selected' : '' }}>تم الحل</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>مرفوض</option>
            </select>
            <select name="year" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                <option value="">كل السنوات</option>
                @foreach(range(date('Y'), 2020) as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            <select name="month" class="bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2.5 text-sm">
                <option value="">كل الشهور</option>
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-gray-800 dark:bg-gray-700 text-white px-4 py-2.5 rounded-lg text-sm">بحث</button>
                <a href="{{ route('admin.testNotes.index') }}" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 py-2.5 rounded-lg text-sm text-center">إعادة</a>
            </div>
        </div>
    </form>

    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800">
        @if($testNotes->isEmpty())
            <p class="p-8 text-gray-400 dark:text-gray-500 text-sm text-center">لا توجد ملاحظات</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">العميل</th>
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">العنوان</th>
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">المنصة</th>
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">المرحلة</th>
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">الأولوية</th>
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">الحالة</th>
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">حل بواسطة</th>
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">التاريخ</th>
                            <th class="py-3 px-5 text-gray-500 dark:text-gray-400 font-medium">إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($testNotes as $note)
                            <tr class="border-b border-gray-100 dark:border-gray-800 last:border-0 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="py-3.5 px-5">{{ $note->user->name }}</td>
                                <td class="py-3.5 px-5">
                                    <a href="{{ route('admin.testNotes.show', $note->id) }}" class="text-primary hover:underline font-medium">{{ $note->title }}</a>
                                </td>
                                <td class="py-3.5 px-5">
                                    @if($note->platform === 'web')
                                        <span class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300">ويب</span>
                                    @elseif($note->platform === 'mobile')
                                        <span class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full bg-purple-50 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300">موبايل</span>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5">{{ $note->phase ? 'المرحلة ' . $note->phase : '-' }}</td>
                                <td class="py-3.5 px-5">@include('components.priority-badge', ['priority' => $note->priority])</td>
                                <td class="py-3.5 px-5">@include('components.status-badge', ['status' => $note->status])</td>
                                <td class="py-3.5 px-5 text-gray-500 dark:text-gray-400">{{ $note->solver?->name ?? '-' }}</td>
                                <td class="py-3.5 px-5 text-gray-400 dark:text-gray-500">{{ $note->created_at->format('Y-m-d') }}</td>
                                <td class="py-3.5 px-5">
                                    <form method="POST" action="{{ route('admin.testNotes.transfer', $note->id) }}" onsubmit="return confirm('نقل هذه الملاحظة إلى الطلبات؟ ستختفي من ملاحظات الاختبار وستبقى بالمرفقات والتعليقات.')">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                            نقل للطلبات
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-800">{{ $testNotes->links() }}</div>
        @endif
    </div>
@endsection
