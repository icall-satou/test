<?php

namespace App\Providers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;
use League\Flysystem\Sftp\SftpAdapter;

class SftpServiceProvider extends ServiceProvider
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
        Storage::extend('cleaning_sftp', function ($app, $config) {
            return new Filesystem(new SftpAdapter([
              'host'        => $config['host'],
              'port'        => $config['port'],
              'username'    => $config['username'],
              'password'    => $config['password'],
              'root'        => $config['root'],
              'timeout'     => $config['timeout'],
            ]));
        });
    }
}
