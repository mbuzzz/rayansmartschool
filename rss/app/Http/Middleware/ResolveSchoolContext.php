<?php

namespace App\Http\Middleware;

use App\Domain\Settings\Models\AppSetting;
use App\Domain\Settings\Services\SchoolContextResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ResolveSchoolContext
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Schema::hasTable('settings')) {
            return $next($request);
        }

        $general = AppSetting::where('key', 'general')->first();
        $locale = $general?->value['locale'] ?? null;
        if (is_string($locale) && $locale !== '') {
            app()->setLocale($locale);
        }

        $context = app(SchoolContextResolver::class)->resolve();
        app()->instance('schoolContext', $context);
        view()->share('schoolContext', $context);

        return $next($request);
    }
}
