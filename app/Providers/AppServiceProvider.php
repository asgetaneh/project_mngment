<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;
use App\Models\Project;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Safely share projects with the layout
        View::composer('layouts.app', function ($view) {
            try {
                $projects = Project::select('id', 'name')->orderBy('name')->get();
            } catch (\Throwable $e) {
                Log::warning('Projects composer: DB unavailable, returning empty collection.');
                $projects = collect();
            }

            $view->with('projects', $projects);
        });
    }
}
