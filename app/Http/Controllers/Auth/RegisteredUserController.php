<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\iPAX_Client_Manage\D_ClientAccount;
use App\Models\iPAX_Client_Manage\D_ClientRole;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:ipax_client_manage.D_ClientAccount'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'client_id' => ['required', 'integer', 'exists:ipax_client_manage.M_Client'],
            'role' => ['required', 'integer', Rule::in(array_values(config("const.ROLE_LIST")))],
        ]);

        $user = D_ClientAccount::create([
            'name' => $request->name,
            'email' => $request->email,
            //'password' => Hash::make($request->password),
            'password' => $request->password,
            'client_id' => $request->client_id,
            'role' => $request->role,
        ]);

        event(new Registered($user));

        $role = D_ClientRole::insert([
            'client_account_id' => $user->id,
            'client_role_check' => 3,
            'client_role_opt' => 3,
            'client_role_clean' => 3,
            'client_role_other' => 3,
        ]);

        event(new Registered($role));

        // アカウント登録後の自動ログイン無効化
        // Auth::login($user);

        // return redirect(RouteServiceProvider::HOME);
        // 登録成功画面に遷移
        return view('auth.register_success', ['request' => $request]);
    }
}
