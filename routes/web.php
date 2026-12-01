<?php

use App\Http\Controllers\Admin\AdminClientController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminExtremeNoteController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminRequestController;
use App\Http\Controllers\Admin\AdminReleaseNoteController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminTestNoteController;
use App\Http\Controllers\Client\ClientDashboardController;
use App\Http\Controllers\Client\ClientExtremeNoteController;
use App\Http\Controllers\Client\ClientMessageController;
use App\Http\Controllers\Client\ClientNotificationController;
use App\Http\Controllers\Client\ClientRequestController;
use App\Http\Controllers\Client\ClientReleaseNoteController;
use App\Http\Controllers\Client\ClientStorageController;
use App\Http\Controllers\Client\ClientTestNoteController;
use App\Models\ExtremeNoteMediaFile;
use App\Models\ExtremeNoteReply;
use App\Models\MediaFile;
use App\Models\Reply;
use App\Models\TestNoteMediaFile;
use App\Models\TestNoteReply;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\AuthController;

Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('client.dashboard');

    Route::get('/requests', [ClientRequestController::class, 'index'])->name('client.requests.index');
    Route::get('/requests/create', [ClientRequestController::class, 'create'])->name('client.requests.create');
    Route::post('/requests', [ClientRequestController::class, 'store'])->name('client.requests.store');
    Route::get('/requests/{id}', [ClientRequestController::class, 'show'])->name('client.requests.show');
    Route::post('/requests/{id}/reply', [ClientRequestController::class, 'reply'])->name('client.requests.reply');
    Route::post('/requests/{id}/rating', [ClientRequestController::class, 'rate'])->name('client.requests.rate');

    Route::get('/notifications', [ClientNotificationController::class, 'index'])->name('client.notifications.index');

    Route::get('/messages', [ClientMessageController::class, 'index'])->name('client.messages.index');
    Route::post('/messages/{id}/read', [ClientMessageController::class, 'markAsRead'])->name('client.messages.read');
    Route::get('/messages/attachments/{id}', [ClientMessageController::class, 'attachment'])->name('client.messages.attachment');

    Route::get('/storage-files', [ClientStorageController::class, 'index'])->name('client.storage.index');

    Route::get('/test-notes', [ClientTestNoteController::class, 'index'])->name('client.testNotes.index');
    Route::get('/test-notes/create', [ClientTestNoteController::class, 'create'])->name('client.testNotes.create');
    Route::post('/test-notes', [ClientTestNoteController::class, 'store'])->name('client.testNotes.store');
    Route::get('/test-notes/{id}', [ClientTestNoteController::class, 'show'])->name('client.testNotes.show');
    Route::post('/test-notes/{id}/reply', [ClientTestNoteController::class, 'reply'])->name('client.testNotes.reply');
    Route::post('/test-notes/{id}/rating', [ClientTestNoteController::class, 'rate'])->name('client.testNotes.rate');

    Route::get('/extreme-notes', [ClientExtremeNoteController::class, 'index'])->name('client.extremeNotes.index');
    Route::get('/extreme-notes/{id}', [ClientExtremeNoteController::class, 'show'])->name('client.extremeNotes.show');
    Route::post('/extreme-notes/{id}/reply', [ClientExtremeNoteController::class, 'reply'])->name('client.extremeNotes.reply');
    Route::post('/extreme-notes/{id}/rating', [ClientExtremeNoteController::class, 'rate'])->name('client.extremeNotes.rate');

    Route::get('/release-notes', [ClientReleaseNoteController::class, 'index'])->name('client.releaseNotes.index');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/requests', [AdminRequestController::class, 'index'])->name('admin.requests.index');
    Route::get('/requests/{id}', [AdminRequestController::class, 'show'])->name('admin.requests.show');
    Route::patch('/requests/{id}/status', [AdminRequestController::class, 'updateStatus'])->name('admin.requests.updateStatus');
    Route::post('/requests/{id}/reply', [AdminRequestController::class, 'reply'])->name('admin.requests.reply');

    Route::get('/messages/create', [AdminMessageController::class, 'create'])->name('admin.messages.create');
    Route::post('/messages', [AdminMessageController::class, 'store'])->name('admin.messages.store');

    Route::get('/clients', [AdminClientController::class, 'index'])->name('admin.clients.index');

    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');

    Route::get('/test-notes', [AdminTestNoteController::class, 'index'])->name('admin.testNotes.index');
    Route::get('/test-notes/{id}', [AdminTestNoteController::class, 'show'])->name('admin.testNotes.show');
    Route::patch('/test-notes/{id}/status', [AdminTestNoteController::class, 'updateStatus'])->name('admin.testNotes.updateStatus');
    Route::post('/test-notes/{id}/reply', [AdminTestNoteController::class, 'reply'])->name('admin.testNotes.reply');
    Route::post('/test-notes/{id}/transfer', [AdminTestNoteController::class, 'transfer'])->name('admin.testNotes.transfer');

    Route::get('/extreme-notes', [AdminExtremeNoteController::class, 'index'])->name('admin.extremeNotes.index');
    Route::get('/extreme-notes/create', [AdminExtremeNoteController::class, 'create'])->name('admin.extremeNotes.create');
    Route::post('/extreme-notes', [AdminExtremeNoteController::class, 'store'])->name('admin.extremeNotes.store');
    Route::get('/extreme-notes/{id}', [AdminExtremeNoteController::class, 'show'])->name('admin.extremeNotes.show');
    Route::patch('/extreme-notes/{id}/status', [AdminExtremeNoteController::class, 'updateStatus'])->name('admin.extremeNotes.updateStatus');
    Route::post('/extreme-notes/{id}/reply', [AdminExtremeNoteController::class, 'reply'])->name('admin.extremeNotes.reply');

    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [AdminSettingsController::class, 'update'])->name('admin.settings.update');

    Route::get('/release-notes', [AdminReleaseNoteController::class, 'index'])->name('admin.releaseNotes.index');
    Route::get('/release-notes/create', [AdminReleaseNoteController::class, 'create'])->name('admin.releaseNotes.create');
    Route::post('/release-notes', [AdminReleaseNoteController::class, 'store'])->name('admin.releaseNotes.store');
    Route::get('/release-notes/{id}/edit', [AdminReleaseNoteController::class, 'edit'])->name('admin.releaseNotes.edit');
    Route::put('/release-notes/{id}', [AdminReleaseNoteController::class, 'update'])->name('admin.releaseNotes.update');
    Route::delete('/release-notes/{id}', [AdminReleaseNoteController::class, 'destroy'])->name('admin.releaseNotes.destroy');
});

/*
|--------------------------------------------------------------------------
| Storage (serve files)
|--------------------------------------------------------------------------
*/
Route::get('/storage/serve/{id}', function ($id) {
    $file = MediaFile::findOrFail($id);

    if (Auth::guard('admin')->check() || $file->user_id === Auth::id()) {
        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    abort(403);
})->name('storage.serve');

Route::get('/storage/inline/{id}', function ($id) {
    $file = MediaFile::findOrFail($id);

    if (Auth::guard('admin')->check() || $file->user_id === Auth::id()) {
        $path = Storage::disk('local')->path($file->path);
        $mime = Storage::disk('local')->mimeType($file->path);
        $size = filesize($path);

        $headers = [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . $file->original_name . '"',
            'Accept-Ranges'       => 'bytes',
            'Content-Length'      => $size,
        ];

        if (str_starts_with($mime, 'video/') || str_starts_with($mime, 'audio/')) {
            if (request()->hasHeader('Range')) {
                $range = request()->header('Range');
                preg_match('/bytes=(\d+)-(\d*)/', $range, $matches);
                $start = intval($matches[1]);
                $end = isset($matches[2]) && $matches[2] !== '' ? intval($matches[2]) : $size - 1;
                $chunkSize = $end - $start + 1;

                header('HTTP/1.1 206 Partial Content');
                header("Content-Range: bytes {$start}-{$end}/{$size}");
                header("Content-Length: {$chunkSize}");
                header("Content-Type: {$mime}");
                header("Accept-Ranges: bytes");

                $fp = fopen($path, 'r');
                fseek($fp, $start);
                echo fread($fp, $chunkSize);
                fclose($fp);
                exit;
            }
        }

        return response()->file($path, $headers);
    }

    abort(403);
})->name('storage.inline');

Route::get('/release-notes/image/{id}', [ClientReleaseNoteController::class, 'image'])->name('releaseNotes.image');

Route::get('/storage/reply-image/{id}', function ($id) {
    $reply = Reply::findOrFail($id);
    $clientRequest = $reply->request;

    if (Auth::guard('admin')->check() || $clientRequest->user_id === Auth::id()) {
        if (!$reply->image_path || !Storage::disk('local')->exists($reply->image_path)) {
            abort(404);
        }

        $path = Storage::disk('local')->path($reply->image_path);

        return response()->file($path, [
            'Content-Type'        => Storage::disk('local')->mimeType($reply->image_path),
            'Content-Disposition' => 'inline; filename="' . basename($reply->image_path) . '"',
        ]);
    }

    abort(403);
})->name('reply.image');

/*
|--------------------------------------------------------------------------
| Test Notes (ملاحظات الاختبار) — serve files
|--------------------------------------------------------------------------
*/
Route::get('/test-notes-media/serve/{id}', function ($id) {
    $file = TestNoteMediaFile::findOrFail($id);

    if (Auth::guard('admin')->check() || $file->user_id === Auth::id()) {
        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    abort(403);
})->name('testNotes.media.serve');

Route::get('/test-notes-media/inline/{id}', function ($id) {
    $file = TestNoteMediaFile::findOrFail($id);

    if (Auth::guard('admin')->check() || $file->user_id === Auth::id()) {
        $path = Storage::disk('local')->path($file->path);
        $mime = Storage::disk('local')->mimeType($file->path);
        $size = filesize($path);

        $headers = [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . $file->original_name . '"',
            'Accept-Ranges'       => 'bytes',
            'Content-Length'      => $size,
        ];

        if (str_starts_with($mime, 'video/') || str_starts_with($mime, 'audio/')) {
            if (request()->hasHeader('Range')) {
                $range = request()->header('Range');
                preg_match('/bytes=(\d+)-(\d*)/', $range, $matches);
                $start = intval($matches[1]);
                $end = isset($matches[2]) && $matches[2] !== '' ? intval($matches[2]) : $size - 1;
                $chunkSize = $end - $start + 1;

                header('HTTP/1.1 206 Partial Content');
                header("Content-Range: bytes {$start}-{$end}/{$size}");
                header("Content-Length: {$chunkSize}");
                header("Content-Type: {$mime}");

                $fp = fopen($path, 'r');
                fseek($fp, $start);
                echo fread($fp, $chunkSize);
                fclose($fp);
                exit;
            }
        }

        return response()->file($path, $headers);
    }

    abort(403);
})->name('testNotes.media.inline');

Route::get('/test-notes/reply-image/{id}', function ($id) {
    $reply = TestNoteReply::findOrFail($id);
    $testNote = $reply->testNote;

    if (Auth::guard('admin')->check() || $testNote->user_id === Auth::id()) {
        if (!$reply->image_path || !Storage::disk('local')->exists($reply->image_path)) {
            abort(404);
        }

        $path = Storage::disk('local')->path($reply->image_path);

        return response()->file($path, [
            'Content-Type'        => Storage::disk('local')->mimeType($reply->image_path),
            'Content-Disposition' => 'inline; filename="' . basename($reply->image_path) . '"',
        ]);
    }

    abort(403);
})->name('testNotes.reply.image');

/*
|--------------------------------------------------------------------------
| Extreme Notes (ملاحظات من اكستريم) — serve files
|--------------------------------------------------------------------------
*/
Route::get('/extreme-notes-media/serve/{id}', function ($id) {
    $file = ExtremeNoteMediaFile::findOrFail($id);

    if (Auth::guard('admin')->check() || $file->user_id === Auth::id()) {
        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    abort(403);
})->name('extremeNotes.media.serve');

Route::get('/extreme-notes-media/inline/{id}', function ($id) {
    $file = ExtremeNoteMediaFile::findOrFail($id);

    if (Auth::guard('admin')->check() || $file->user_id === Auth::id()) {
        $path = Storage::disk('local')->path($file->path);
        $mime = Storage::disk('local')->mimeType($file->path);
        $size = filesize($path);

        $headers = [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . $file->original_name . '"',
            'Accept-Ranges'       => 'bytes',
            'Content-Length'      => $size,
        ];

        if (str_starts_with($mime, 'video/') || str_starts_with($mime, 'audio/')) {
            if (request()->hasHeader('Range')) {
                $range = request()->header('Range');
                preg_match('/bytes=(\d+)-(\d*)/', $range, $matches);
                $start = intval($matches[1]);
                $end = isset($matches[2]) && $matches[2] !== '' ? intval($matches[2]) : $size - 1;
                $chunkSize = $end - $start + 1;

                header('HTTP/1.1 206 Partial Content');
                header("Content-Range: bytes {$start}-{$end}/{$size}");
                header("Content-Length: {$chunkSize}");
                header("Content-Type: {$mime}");
                header("Accept-Ranges: bytes");

                $fp = fopen($path, 'r');
                fseek($fp, $start);
                echo fread($fp, $chunkSize);
                fclose($fp);
                exit;
            }
        }

        return response()->file($path, $headers);
    }

    abort(403);
})->name('extremeNotes.media.inline');

Route::get('/extreme-notes/reply-image/{id}', function ($id) {
    $reply = ExtremeNoteReply::findOrFail($id);
    $extremeNote = $reply->extremeNote;

    if (Auth::guard('admin')->check() || $extremeNote->user_id === Auth::id()) {
        if (!$reply->image_path || !Storage::disk('local')->exists($reply->image_path)) {
            abort(404);
        }

        $path = Storage::disk('local')->path($reply->image_path);

        return response()->file($path, [
            'Content-Type'        => Storage::disk('local')->mimeType($reply->image_path),
            'Content-Disposition' => 'inline; filename="' . basename($reply->image_path) . '"',
        ]);
    }

    abort(403);
})->name('extremeNotes.reply.image');
