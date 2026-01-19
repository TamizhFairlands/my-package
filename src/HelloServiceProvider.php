<?php

namespace Tamizh\HelloPackage;

use Illuminate\Support\ServiceProvider;

class HelloServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/routes/web.php');
       $this->loadViewsFrom(__DIR__.'/resources/views','hello');
    }

    public function register()
    {
        $this->app->singleton('hello-package', function () {
            return new Hello();
        });
    }
}
