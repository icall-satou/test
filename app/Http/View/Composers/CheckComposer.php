<?php

namespace App\Http\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CheckComposer
{
    public function compose(View $view)
    {
        $user = Auth::user();
        if ($user) {
            $can_check_view = Gate::allows('auth_view', 'CHECK');
            $can_check_additional_update = Gate::allows('auth_additional_update', 'CHECK');
            $can_check_delete = Gate::allows('auth_delete', 'CHECK');
        } else {
            $can_check_view = false;
            $can_check_additional_update = false;
            $can_check_delete = false;
        }

        $view->with([
            'can_check_view' => $can_check_view,
            'can_check_additional_update' => $can_check_additional_update,
            'can_check_delete' => $can_check_delete,
        ]);
    }
}
