<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/dashboard';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        $domain = strtolower(env('INSTITUTIONAL_DOMAIN', '@elalto.gob.bo'));
        $userEmail = strtolower($user->email);

        if (!str_ends_with($userEmail, $domain)) {
            auth()->logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Acceso restringido. Solo se permiten correos institucionales (' . $domain . ').']);
        }

        return redirect()->intended($this->redirectPath());
    }
}
