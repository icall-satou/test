<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class ValidatorServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        /**
         * ドメインのフォーマットチェック
         */
        Validator::extend('domain', function ($attribute, $value, $parameters, $validator) {
            $is_valid = false;
            $check = preg_match("/^([A-Za-z0-9][A-Za-z0-9\-]{0,61}\.)+[A-Za-z]+$/", $value);
            if ($check !== 0) {
                $is_valid = true;
            }
            return $is_valid;
        });
    }
}
