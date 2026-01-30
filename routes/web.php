<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// লগইন পেজ - চেক করবে অলরেডি লগইন কি না
Route::get('/admin/login', function () {
    // যদি সেশনে আগে থেকেই 'is_admin' থাকে, তবে তাকে সরাসরি এডমিনে পাঠিয়ে দাও
    if (session()->has('is_admin')) {
        return redirect()->route('admin.index');
    }

    return ('
   <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background-color: #0f172a; font-family: ”Inter”, sans-serif; padding: 20px;">

    <div style="width: 100%; max-width: 400px; background: #1e293b; padding: 40px; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3); border: 1px solid #334155;">

        <div style="text-align: center; margin-bottom: 30px;">
            <div style="display: inline-block; background: linear-gradient(135deg, #38bdf8, #818cf8); padding: 12px; border-radius: 12px; margin-bottom: 15px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            </div>
            <h2 style="color: #f8fafc; font-size: 24px; font-weight: 700; margin: 0;">Admin Access</h2>
            <p style="color: #94a3b8; font-size: 14px; margin-top: 8px;">Please enter your password to continue</p>
        </div>

        <form action="'.url('/admin/login').'" method="POST">
            '.csrf_field().'

            <div style="margin-bottom: 20px;">
                <input type="password"
                       name="password"
                       placeholder="••••••••"
                       required
                       style="width: 100%; padding: 12px 16px; background: #0f172a; border: 1px solid #334155; border-radius: 8px; color: #f8fafc; font-size: 16px; outline: none; transition: border-color 0.2s; box-sizing: border-box;"
                       onfocus="this.style.borderColor=\'#38bdf8\'"
                       onblur="this.style.borderColor=\'#334155\'">
            </div>

            <button type="submit"
                    style="width: 100%; padding: 12px; background: linear-gradient(to right, #38bdf8, #6366f1); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: transform 0.2s, opacity 0.2s;"
                    onmouseover="this.style.opacity=\'0.9\'; this.style.transform=\'translateY(-1px)\'"
                    onmouseout="this.style.opacity=\'1\'; this.style.transform=\'translateY(0)\'">
                Login to Dashboard
            </button>
        </form>

        <div style="text-align: center; margin-top: 25px;">
            <a href="/" style="color: #94a3b8; text-decoration: none; font-size: 13px; transition: color 0.2s;" onmouseover="this.style.color=\'#f8fafc\'" onmouseout="this.style.color=\'#94a3b8\'">
                ← Back to Home
            </a>
        </div>
    </div>
</div>

    ');
})->name('admin.login');

// ২. লগইন লজিক (পাসওয়ার্ড চেক করে সেশনে ডাটা রাখবে)
Route::post('/admin/login', function (Request $request) {
    if ($request->password === 'Abcd@@12') { // এখানে আপনার নিজের পাসওয়ার্ড দিন
        session(['is_admin' => true]);

        return redirect()->route('admin.index');
    }
    return 'Wrong Password! <a href="'.url('/admin/login').'">Try Again</a>';
});



// মুভি দেখার পেজ (Public)
Route::get('/play/{slug}', [MovieController::class, 'show'])->name('movie.show');

Route::middleware(['admin.auth'])->group(function () {

    // if(!(session('is_admin'))) {
    //     return redirect()->to('/admin/login');
    // }

    // এডমিন প্যানেল রাউটস (সহজ রাখার জন্য এখানে দিচ্ছি)
    Route::get('/admin', [MovieController::class, 'index'])->name('admin.index');
    Route::post('/admin/store', [MovieController::class, 'store'])->name('admin.store');

    Route::post('/admin/update-ad', [MovieController::class, 'updateAd'])->name('admin.updateAd');
    Route::delete('/admin/movie/{id}', [MovieController::class, 'destroy'])->name('admin.destroy');



    // লগআউট রাউটটি এখানে রাখুন
    Route::get('/admin/logout', function () {
        session()->forget('is_admin');
        return redirect()->route('admin.login')->with('success', 'Logged out safely!');
    })->name('admin.logout');
});


Route::get('/video-player/{id}/{type}', function ($id, $type) {
    return view('video_watch', ['id' => $id, 'type' => $type]);
});
