<?php

namespace App\Providers;

use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // log every query when DB_LOGGING=true
        if (filter_var(env('DB_LOGGING'), FILTER_VALIDATE_BOOLEAN)) {
            DB::listen(function (QueryExecuted $query) {
                logger()->debug($query->sql, [
                    'bindings' => $query->bindings,
                    'time_ms' => $query->time,
                ]);
            });
        }
    }
}
