<?php

use App\Http\Controllers\HomeController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Sitemap\SitemapGenerator;

Route::get('/', function () {
    return view('index');
    // return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/servicios',  function () {
        return view('servicios');
    })
    ->name('servicios');

Route::get('/nosotros',  function () {
        return view('nosotros');
    })
    ->name('nosotros');

Route::get('/generar-sitemap', function () {
    SitemapGenerator::create('https://gijac.com')
        ->writeToFile(public_path('sitemap.xml'));

    return 'Sitemap generado';
});

// Auth Redes
Route::get('/login-google', function () {
    return Socialite::driver('google')->redirect();
})->name('login-google');

Route::get('/google-callback', function () {
    $usuario = Socialite::driver('google')->user();

    $validarUsuario = User::where([
        'email'  => $usuario?->email,
        'estado' => User::ACTIVO,
    ])->first();

    if ($validarUsuario) {
        $validarAutenticaciones = User::with('autenticacion')->where([
        'email'  => $usuario?->email,
        'estado' => User::ACTIVO,
        ])
        ->whereHas('autenticacion', function($query) use($usuario) {
        $query->where([
            'external_id'   => $usuario?->id,
            'external_auth' => 'google'
        ]);
        })
        ->first();

        if (!$validarAutenticaciones) {
            Autenticacion::updateOrCreate([
                'cod_usuario' => $validarUsuario->id,
                'external_auth' => 'google',
            ], [
                'external_id' => $usuario->id,
            ]);
        }

        Auth::login($validarUsuario);

        return redirect(route('home'));
    } else {
        $validarUsuario = User::create([
            'nombre' => $usuario?->user['given_name'] ?? 'N/A',
            'apellido' => $usuario?->user['family_name'] ?? 'N/A',
            'email' => $usuario?->email,
            'foto' => $usuario?->avatar,
            'demo' => 1,
            'external_id' => $usuario?->id,
        ]);

        $validarUsuario->assignRole(User::ROL_CLIENTE);

        Autenticacion::updateOrCreate([
            'cod_usuario' => $validarUsuario->id,
            'external_auth' => 'google',
        ], [
            'external_id' => $usuario->id,
        ]);

        Auth::login($validarUsuario);
    }

    return redirect(route('login'))->with('error', 'El usuario no se encuentra en nuestra base de datos.');
});

Route::get('/cuida', function () {
    return view('cuida.index');
})->name('cuida.index');

Route::get('/cuida/politica-privacidad', function () {
    return view('cuida.privacidad');
})->name('cuida.privacidad');

Route::get('/cuida/eliminacion-datos', function () {
    return view('cuida.eliminacion-datos');
})->name('cuida.eliminacion-datos');

Route::get('/cuida/terminos-condiciones', function () {
    return view('cuida.terminos-condiciones');
})->name('cuida.terminos-condiciones');
