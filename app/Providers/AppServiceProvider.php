<?php

namespace App\Providers;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('inertia.testing.view-finder', function () {
            return new class
            {
                public function find(string $name): string
                {
                    $slash = strpos($name, '/');
                    $module = $slash === false ? $name : substr($name, 0, $slash);
                    $page = $slash === false ? $name : substr($name, $slash + 1);
                    $path = resource_path("js/modules/{$module}/pages/{$page}.tsx");

                    if (! is_file($path)) {
                        throw new \InvalidArgumentException("View [{$name}] not found.");
                    }

                    return $path;
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Blueprint::macro('customColumns', function () {
            /** @var \Illuminate\Database\Schema\Blueprint $this */
            $this->unsignedBigInteger('created_by')->nullable();
            $this->unsignedBigInteger('updated_by')->nullable();
            $this->unsignedBigInteger('deleted_by')->nullable();
            $this->timestamps();
            $this->softDeletes();
        });
    }
}
