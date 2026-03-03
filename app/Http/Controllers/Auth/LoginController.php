<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Default redirect path after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Override default login field to use civil_registry.
     *
     * @return string
     */
    public function username()
    {
        return 'civil_registry';
    }

    /**
     * Redirect user after login if a redirect URL was provided.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function authenticated(Request $request, $user)
{
    if ($request->has('redirect') && $request->get('redirect')) {
        return redirect($request->get('redirect'));
    }

    if (in_array('admin', $user->roles_name)) {
        return redirect()->route('home');
    }

    if (in_array('user', $user->roles_name)) {
        return redirect()->route('home');
    }

    // توجيه افتراضي لأي دور غير معروف
    return redirect('/');
}

    
    
    
    

}
