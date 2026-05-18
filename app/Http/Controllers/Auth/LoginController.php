<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\User;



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
        protected $redirectTo = RouteServiceProvider::HOME;

        /**
         * Create a new controller instance.
         *
         * @return void
         */
        public function __construct()
        {
            $this->middleware('guest')->except('logout');
            
        }

        public function username()
        {
            return 'nro_policia';
        }

        protected function authenticated(Request $request, $user)
        {
            $now = Carbon::now();

            $pgrad = $user->militar->pgrad->sigla ?? '';

            Log::channel('access_logs')->info('Acesso ao sistema', [
                'user_id' => $user->id,
                'nome'    => $pgrad . ' ' . $user->nome,
                'date' => $now->format('d-m-Y'),
                'time' => $now->toTimeString(),
            ]);
        }
}
