<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Socialite;
use App\User;
use Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    public function redirectTo()
    {
        return route('admin.main.assessment.index');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from GitHub.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback($provider)
    {
        // dd($provider);
        $user = Socialite::driver($provider)->stateless()->user();

        // dd($user);

        $add = User::where('provider_id', $user->getId())->where('provider', $provider)->first();

        if(!$add){
            $check = User::where('email', $user->getEmail())->first();
            if(!$check){
                $add = User::create([
                    'email' => $user->getEmail(),
                    'name' => $user->getName(),
                    'provider_id' => $user->getId(),
                    'provider' => $provider
                ]);
            }else{
                return redirect()->route('login')->with('error-google', 'Anda sudah terhubung dengan akun '.$check->provider.', silahkan login menggunakan akun '.$check->provider.' anda.');
            }
        }



        Auth::login($add, true);
        // $user->token;
        return redirect($this->redirectTo);
    }
}
