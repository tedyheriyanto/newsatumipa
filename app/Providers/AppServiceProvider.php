<?php

namespace App\Providers;

use App\Models\SeminarSidang;
use App\Models\TugasAkhir;
use App\Observers\VerifiedObserver;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;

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
        //    TugasAkhir::observe(VerifiedObserver::class);
        //   SeminarSidang::observe(VerifiedObserver::class);
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');
    }
}
