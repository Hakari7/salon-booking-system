<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;


class SocialLoginController extends Controller
{
    public function redirect($provider){
    return Socialite::driver($provider)->redirect();

    }

    public function callback($provider){
        $socialuser = Socialite::driver($provider)->user();

         $user = User::updateOrCreate([
        'provider_id' => $socialuser->id,
    ], [
        'name' => $socialuser->name,
        'nickname' => $socialuser->nickname,
        'email' => $socialuser->email,
        'profile' =>$socialuser->avatar,
        'role' => 'user',
        'provider' => $provider,
        'provider_id' => $socialuser->id,
        'provider_token' => $socialuser->token,


    ]);

    Auth::login($user);


    return match ($user->role) {
        'superadmin' => redirect()->route('superadmin.dashboard'),
        'admin'      => redirect()->route('admin.admindashboard'),
        'user'       => redirect()->route('user#home'),
        default      => redirect('/'),
    };
    }
}
