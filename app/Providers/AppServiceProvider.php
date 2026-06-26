<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\BackgroundCheckExport;
use App\Models\CaseFile;
use App\Models\ReportExport;
use App\Policies\BackgroundCheckExportPolicy;
use App\Policies\CaseFilePolicy;
use App\Policies\ReportExportPolicy;
use App\Research\ConfiguredSearchApiProvider;
use App\Research\ResearchProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ResearchProvider::class, ConfiguredSearchApiProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(CaseFile::class, CaseFilePolicy::class);
        Gate::policy(ReportExport::class, ReportExportPolicy::class);
        Gate::policy(BackgroundCheckExport::class, BackgroundCheckExportPolicy::class);

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip() ?: 'api');
        });
    }
}
