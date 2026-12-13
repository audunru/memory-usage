<?php

namespace audunru\MemoryUsage;

use audunru\MemoryUsage\Http\Middleware\LogMemoryUsage;
use audunru\MemoryUsage\Http\Middleware\LogSlowResponse;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\Facades\Event;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class MemoryUsageServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('memory-usage')
            ->hasConfigFile();
    }

    /**
     * Register any package services.
     */
    public function packageBooted()
    {
        // LogMemoryUsage is prepended last, so it measures before LogSlowResponse writes its log
        if (config('memory-usage.slow_response_enabled')) {
            $this->callAfterResolving(Kernel::class, fn (Kernel $kernel) => $kernel->prependMiddleware(LogSlowResponse::class));
        }
        if (config('memory-usage.enabled')) {
            Event::listen(RouteMatched::class, fn () => memory_reset_peak_usage());
            $this->callAfterResolving(Kernel::class, fn (Kernel $kernel) => $kernel->prependMiddleware(LogMemoryUsage::class));
        }
    }
}
