<?php

namespace App\Http\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OtherComposer
{
    public function compose(View $view)
    {
        $user = Auth::user();
        if ($user) {
            $can_other_view = Gate::allows('auth_view', 'OTHER');
            $can_other_delete = Gate::allows('auth_delete', 'OTHER');
        } else {
            $can_other_view = false;
            $can_other_delete = false;
        }

        $view->with([
            'can_other_view' => $can_other_view,
            'can_other_delete' => $can_other_delete,
        ]);
    }
}
