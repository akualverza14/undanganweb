<?php

use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CatalogAdminController;
use App\Http\Controllers\Admin\InvitationAdminController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TemplateController as AdminTemplateController;
use App\Http\Controllers\Admin\UserQuotaController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\InvitationController as CustomerInvitationController;
use App\Http\Controllers\Public\InvitationPublicController;
use App\Models\ActivityLog;
use App\Models\Catalog;
use App\Models\Invitation;
use App\Models\Setting;
use App\Models\Template;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Halaman Utama, Auth, Demo & Dashboard Redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $templates = collect();
    if (class_exists(Template::class)) {
        try {
            $templates = Template::latest()->get();
        } catch (\Throwable $e) {
            $templates = collect();
        }
    }

    $catalogs = collect();
    if (class_exists(Catalog::class)) {
        try {
            $catalogs = Catalog::orderBy('urutan')->latest()->get();
        } catch (\Throwable $e) {
            try {
                $catalogs = Catalog::latest()->get();
            } catch (\Throwable $e2) {
                $catalogs = collect();
            }
        }
    }

    if ($catalogs->isEmpty() && $templates->isNotEmpty()) {
        $catalogs = $templates;
    }

    $activeInvitations = collect();
    try {
        $activeInvitations = Invitation::where('is_active', true)->latest()->get();
    } catch (\Throwable $e) {
        $activeInvitations = collect();
    }

    return view()->exists('welcome')
        ? view('welcome', compact('templates', 'catalogs', 'activeInvitations'))
        : redirect()->route('customer.dashboard');
})->name('home');

$renderMarlonView = function () {
    $invitation = null;
    $isDemo = true;

    foreach (['marlon-lastiar', 'invitations.marlon-lastiar', 'undangan-marlon-lastiar'] as $viewName) {
        if (view()->exists($viewName)) {
            return view($viewName, compact('invitation', 'isDemo'));
        }
    }

    abort(404, 'View undangan Marlon & Lastiar belum ditemukan.');
};

Route::get('/royal-ethnic', function () {
    $invitation = null;
    $isDemo = true;
    return view('royal-ethnic', compact('invitation', 'isDemo'));
})->name('invitation.royal-ethnic');

Route::get('/budi-siti', function () {
    $invitation = null;
    $isDemo = true;
    return view('undangan-budi-siti', compact('invitation', 'isDemo'));
})->name('invitation.budi-siti');

Route::get('/undangan-budi-siti', function () {
    $invitation = null;
    $isDemo = true;
    return view('undangan-budi-siti', compact('invitation', 'isDemo'));
})->name('invitation.undangan-budi-siti');

Route::get('/marlon-lastiar', $renderMarlonView)->name('invitation.marlon-lastiar');
Route::get('/undangan-marlon-lastiar', $renderMarlonView)->name('invitation.undangan-marlon-lastiar');

$renderDemoView = function (string $slug) use ($renderMarlonView) {
    $invitation = null;
    $isDemo = true;

    if ($slug === 'royal-ethnic' && view()->exists('royal-ethnic')) {
        return view('royal-ethnic', compact('invitation', 'isDemo'));
    }

    if (in_array($slug, ['budi-siti', 'undangan-budi-siti'], true) && view()->exists('undangan-budi-siti')) {
        return view('undangan-budi-siti', compact('invitation', 'isDemo'));
    }

    if (
        in_array($slug, ['marlon-lastiar', 'undangan-marlon-lastiar', 'sora-monochrome'], true)
        && (
            view()->exists('marlon-lastiar')
            || view()->exists('invitations.marlon-lastiar')
            || view()->exists('undangan-marlon-lastiar')
        )
    ) {
        return $renderMarlonView();
    }

    return view()->exists('invitation')
        ? view('invitation', compact('invitation', 'isDemo'))
        : view('public.invitation', compact('invitation', 'isDemo'));
};

Route::get('/demo/{slug}', $renderDemoView)->name('template.demo');
Route::get('/template/{slug}', $renderDemoView)->name('template.preview');

Route::get('/guest/{slug}/{token?}', function (Request $request, string $slug, ?string $token = null) {
    $invitation = Invitation::where('slug', $slug)->firstOrFail();
    $guestName = $request->query('to', 'Tamu Undangan');

    return app(InvitationPublicController::class)->show(
        $request->merge(['to' => $guestName]),
        $slug
    );
})->name('guest.generator.show');

Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view()->exists('auth.login') ? view('auth.login') : redirect('/');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    return back()->withErrors([
        'email' => 'Email atau password tidak sesuai.',
    ])->onlyInput('email');
});

Route::get('/register', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view()->exists('auth.register') ? view('auth.register') : redirect('/');
})->name('register');

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6', 'confirmed'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => 'customer',
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login');
    }

    $role = strtolower(trim((string) ($user->role ?? 'customer')));
    $isAdmin = $role === 'admin' || (method_exists($user, 'isAdmin') && $user->isAdmin());

    return $isAdmin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('customer.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Customer Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/invitations/create', [CustomerInvitationController::class, 'create'])->name('invitations.create');
    Route::post('/invitations', [CustomerInvitationController::class, 'store'])->name('invitations.store');

    Route::get('/invitations/{invitation}/edit', function ($invitation) {
        $model = Invitation::where('user_id', Auth::id())
            ->where(function ($q) use ($invitation) {
                $q->where('id', $invitation)->orWhere('slug', $invitation);
            })
            ->firstOrFail();

        $templates = class_exists(Template::class)
            ? Template::where('is_active', true)->orderBy('id')->get()
            : collect();

        if ($templates->isEmpty() && class_exists(Template::class)) {
            $templates = Template::orderBy('id')->get();
        }

        if (class_exists(CustomerInvitationController::class) && method_exists(CustomerInvitationController::class, 'edit')) {
            try {
                return app(CustomerInvitationController::class)->edit($model);
            } catch (\Throwable $e) {
            }
        }

        foreach (['customer.invitations.edit', 'customer.invitations.form'] as $v) {
            if (view()->exists($v)) {
                return view($v, [
                    'invitation' => $model,
                    'templates' => $templates,
                ]);
            }
        }

        return redirect()->route('customer.dashboard')->with('error', 'Halaman edit undangan belum tersedia.');
    })->name('invitations.edit');

    Route::put('/invitations/{invitation}', function (Request $request, $invitation) {
        $model = Invitation::where('user_id', Auth::id())
            ->where(function ($q) use ($invitation) {
                $q->where('id', $invitation)->orWhere('slug', $invitation);
            })
            ->firstOrFail();

        if (class_exists(CustomerInvitationController::class) && method_exists(CustomerInvitationController::class, 'update')) {
            return app(CustomerInvitationController::class)->update($request, $model);
        }

        return redirect()->route('customer.dashboard');
    })->name('invitations.update');

    Route::get('/invitations/{invitation}/checkout', [CustomerInvitationController::class, 'checkout'])->name('invitations.checkout');
    Route::post('/invitations/{invitation}/checkout', [CustomerInvitationController::class, 'processCheckout'])->name('invitations.checkout.store');
    Route::delete('/invitations/{invitation}', [CustomerInvitationController::class, 'destroy'])->name('invitations.destroy');

    Route::get('/guests/{invitation?}', function ($invitation = null) {
        $invitations = Invitation::where('user_id', Auth::id())->latest()->get();
        $selectedInvitation = $invitation !== null
            ? $invitations->first(fn ($item) => (string) $item->id === (string) $invitation || (string) $item->slug === (string) $invitation)
            : null;
        $selectedInvitation ??= $invitations->first();

        if (!$selectedInvitation) {
            return redirect()->route('customer.dashboard')->with('error', 'Data undangan tidak ditemukan.');
        }

        $guests = method_exists($selectedInvitation, 'guests')
            ? $selectedInvitation->guests()->latest()->get()
            : collect();

        return view('customer.guests.index', [
            'invitations' => $invitations,
            'invitation' => $selectedInvitation,
            'selectedInvitation' => $selectedInvitation,
            'guests' => $guests,
        ]);
    })->name('guests.index');

    Route::post('/guests', function (Request $request) {
        return redirect()->route('customer.guests.index');
    })->name('guests.store');

    Route::delete('/guests/{guest}', function ($guest) {
        return redirect()->route('customer.guests.index');
    })->name('guests.destroy');

    Route::get('/recap/{invitation?}', function ($invitation = null) {
        $invitations = Invitation::where('user_id', Auth::id())->latest()->get();
        $selectedInvitation = $invitation !== null
            ? $invitations->first(fn ($item) => (string) $item->id === (string) $invitation || (string) $item->slug === (string) $invitation)
            : null;
        $selectedInvitation ??= $invitations->first();

        if (!$selectedInvitation) {
            return redirect()->route('customer.dashboard')->with('error', 'Data undangan tidak ditemukan.');
        }

        $wishes = method_exists($selectedInvitation, 'wishes')
            ? $selectedInvitation->wishes()->latest()->get()
            : collect();

        return view('customer.recap.index', [
            'invitations' => $invitations,
            'invitation' => $selectedInvitation,
            'selectedInvitation' => $selectedInvitation,
            'wishes' => $wishes,
        ]);
    })->name('recap.index');

    Route::get('/recap/{invitation}/csv', function ($invitation) {
        $model = Invitation::where('user_id', Auth::id())
            ->where(fn ($q) => $q->where('id', $invitation)->orWhere('slug', $invitation))
            ->firstOrFail();

        $rows = method_exists($model, 'wishes') ? $model->wishes()->latest()->get() : collect();
        $csvLines = ["Nama,Kehadiran,Ucapan"];
        foreach ($rows as $row) {
            $nama = str_replace('"', '""', (string) ($row->nama ?? $row->name ?? ''));
            $hadir = str_replace('"', '""', (string) ($row->kehadiran ?? $row->attendance ?? ''));
            $ucapan = str_replace('"', '""', (string) ($row->ucapan ?? $row->message ?? ''));
            $csvLines[] = "\"{$nama}\",\"{$hadir}\",\"{$ucapan}\"";
        }

        return response(implode("\n", $csvLines), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"rekap-{$model->slug}.csv\"",
        ]);
    })->name('recap.csv');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/invitations', [InvitationAdminController::class, 'index'])->name('invitations.index');
    Route::post('/invitations/{invitation}/approve', [InvitationAdminController::class, 'approve'])->name('invitations.approve');
    Route::match(['patch', 'post'], '/invitations/{invitation}/extend', [InvitationAdminController::class, 'extend'])->name('invitations.extend');
    Route::delete('/invitations/{invitation}', [InvitationAdminController::class, 'destroy'])->name('invitations.destroy');

    if (class_exists(UserQuotaController::class) && method_exists(UserQuotaController::class, 'index')) {
        Route::get('/users', [UserQuotaController::class, 'index'])->name('users.index');
    } else {
        Route::get('/users', function () {
            $users = User::where('id', '!=', Auth::id())->withCount('invitations')->latest()->get();
            return view('admin.users.index', compact('users'));
        })->name('users.index');
    }

    Route::delete('/users/{user}', function (User $user) {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Akun yang sedang login tidak bisa dihapus.']);
        }
        $name = $user->name;
        $user->delete();
        return back()->with('success', "User {$name} berhasil dihapus.");
    })->name('users.destroy');

    if (class_exists(AdminTemplateController::class) && method_exists(AdminTemplateController::class, 'index')) {
        Route::get('/templates', [AdminTemplateController::class, 'index'])->name('templates.index');
    } else {
        Route::get('/templates', function () {
            $templates = class_exists(Template::class) ? Template::latest()->get() : collect();
            return view('admin.templates.index', compact('templates'));
        })->name('templates.index');
    }

    if (class_exists(AdminTemplateController::class) && method_exists(AdminTemplateController::class, 'store')) {
        Route::post('/templates', [AdminTemplateController::class, 'store'])->name('templates.store');
    } else {
        Route::post('/templates', function (Request $request) {
            if (class_exists(Template::class)) {
                $data = $request->except(['_token']);
                if (empty($data['slug']) && !empty($data['nama'])) {
                    $data['slug'] = Str::slug($data['nama']) . '-' . Str::lower(Str::random(4));
                }
                if (!array_key_exists('is_active', $data)) {
                    $data['is_active'] = true;
                }
                if ($request->hasFile('thumbnail')) {
                    $data['thumbnail'] = $request->file('thumbnail')->store('templates', 'public');
                }
                Template::create($data);
            }
            return back()->with('success', 'Template berhasil ditambahkan.');
        })->name('templates.store');
    }

    if (class_exists(AdminTemplateController::class) && method_exists(AdminTemplateController::class, 'toggle')) {
        Route::match(['post', 'patch'], '/templates/{id}/toggle', [AdminTemplateController::class, 'toggle'])->name('templates.toggle');
    } else {
        Route::match(['post', 'patch'], '/templates/{id}/toggle', function ($id) {
            if (class_exists(Template::class) && ($tpl = Template::find($id))) {
                $tpl->update(['is_active' => !((bool) $tpl->is_active)]);
            }
            return back()->with('success', 'Status template berhasil diperbarui.');
        })->name('templates.toggle');
    }

    if (class_exists(AdminTemplateController::class) && method_exists(AdminTemplateController::class, 'destroy')) {
        Route::delete('/templates/{id}', [AdminTemplateController::class, 'destroy'])->name('templates.destroy');
    } else {
        Route::delete('/templates/{id}', function ($id) {
            if (class_exists(Template::class)) {
                Template::whereKey($id)->delete();
            }
            return back()->with('success', 'Template berhasil dihapus.');
        })->name('templates.destroy');
    }

    if (class_exists(CatalogAdminController::class) && method_exists(CatalogAdminController::class, 'index')) {
        Route::get('/catalogs', [CatalogAdminController::class, 'index'])->name('catalogs.index');
    } else {
        Route::get('/catalogs', function () {
            $templates = class_exists(Template::class) ? Template::latest()->get() : collect();
            $catalogs = class_exists(Catalog::class) ? Catalog::orderBy('urutan')->latest()->get() : $templates;
            return view('admin.catalogs.index', compact('templates', 'catalogs'));
        })->name('catalogs.index');
    }

    if (class_exists(CatalogAdminController::class) && method_exists(CatalogAdminController::class, 'store')) {
        Route::post('/catalogs', [CatalogAdminController::class, 'store'])->name('catalogs.store');
    } else {
        Route::post('/catalogs', function (Request $request) {
            if (class_exists(Catalog::class)) {
                $data = $request->except(['_token']);
                if ($request->hasFile('thumbnail')) {
                    $data['thumbnail'] = $request->file('thumbnail')->store('catalogs', 'public');
                }
                Catalog::create($data);
            }
            return back()->with('success', 'Katalog berhasil ditambahkan.');
        })->name('catalogs.store');
    }

    if (class_exists(CatalogAdminController::class) && method_exists(CatalogAdminController::class, 'destroy')) {
        Route::delete('/catalogs/{id}', [CatalogAdminController::class, 'destroy'])->name('catalogs.destroy');
    } else {
        Route::delete('/catalogs/{id}', function ($id) {
            if (class_exists(Catalog::class)) {
                Catalog::whereKey($id)->delete();
            }
            return back()->with('success', 'Item katalog berhasil dihapus.');
        })->name('catalogs.destroy');
    }

    if (class_exists(AdminSettingController::class) && method_exists(AdminSettingController::class, 'index')) {
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    } else {
        Route::get('/settings', function () {
            $adminWa = (class_exists(Setting::class) && method_exists(Setting::class, 'getValue'))
                ? Setting::getValue('admin_whatsapp', '6281234567890')
                : '6281234567890';
            return view('admin.settings.index', compact('adminWa'));
        })->name('settings.index');
    }

    if (class_exists(AdminSettingController::class) && method_exists(AdminSettingController::class, 'update')) {
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    } else {
        Route::post('/settings', function (Request $request) {
            $validated = $request->validate(['admin_whatsapp' => ['nullable', 'string', 'max:30']]);
            if (class_exists(Setting::class) && isset($validated['admin_whatsapp'])) {
                Setting::updateOrCreate(
                    ['key' => 'admin_whatsapp'],
                    ['value' => preg_replace('/[^0-9]/', '', $validated['admin_whatsapp'])]
                );
            }
            return back()->with('success', 'Pengaturan berhasil disimpan.');
        })->name('settings.update');
    }

    if (class_exists(AdminActivityLogController::class) && method_exists(AdminActivityLogController::class, 'index')) {
        Route::get('/logs', [AdminActivityLogController::class, 'index'])->name('logs.index');
    } else {
        Route::get('/logs', function (Request $request) {
            $logs = class_exists(ActivityLog::class)
                ? ActivityLog::latest()->paginate(25)
                : new LengthAwarePaginator(collect(), 0, 25, $request->integer('page', 1));
            return view('admin.logs.index', compact('logs'));
        })->name('logs.index');
    }
});

if (file_exists(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}

/*
|--------------------------------------------------------------------------
| Public Invitation Routes (Paling Bawah Agar Tidak Menabrak Route Lain)
|--------------------------------------------------------------------------
*/
Route::get('/u/{slug}', [InvitationPublicController::class, 'show'])->name('invitations.show');
Route::get('/{slug}', [InvitationPublicController::class, 'show'])->name('invitation.show');
Route::post('/{slug}/rsvp', [InvitationPublicController::class, 'submitRsvp'])->name('invitation.rsvp');
Route::post('/{slug}/wish', [InvitationPublicController::class, 'submitWish'])->name('invitation.wish');