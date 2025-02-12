<?php

namespace App\Http\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CleanComposer
{
    public function compose(View $view)
    {
        $user = Auth::user();
        if ($user) {
            $can_clean_view = Gate::allows('auth_view', 'CLEAN');
            $can_clean_additional_update = Gate::allows('auth_additional_update', 'CLEAN');
            $can_clean_delete = Gate::allows('auth_delete', 'CLEAN');
        } else {
            $can_clean_view = false;
            $can_clean_additional_update = false;
            $can_clean_delete = false;
        }

        $view->with([
            'can_clean_view' => $can_clean_view,
            'can_clean_additional_update' => $can_clean_additional_update,
            'can_clean_delete' => $can_clean_delete,
        ]);
    }
}
