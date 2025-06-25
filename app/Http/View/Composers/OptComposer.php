<?php

namespace App\Http\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OptComposer
{
    public function compose(View $view)
    {
        $user = Auth::user();
        if ($user) {
            $can_opt_view = Gate::allows('auth_view', 'OPT');
            $can_opt_wildcard = Gate::allows('auth_view_wildcard');
            $can_opt_delete = Gate::allows('auth_delete', 'OPT');
        } else {
            $can_opt_view = false;
            $can_opt_wildcard = false;
            $can_opt_delete = false;
        }

        $view->with([
            'can_opt_view' => $can_opt_view,
            'can_opt_wildcard' => $can_opt_wildcard,
            'can_opt_delete' => $can_opt_delete,
        ]);
    }
}
