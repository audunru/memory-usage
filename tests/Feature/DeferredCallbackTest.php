<?php

namespace audunru\MemoryUsage\Tests\Feature;

use audunru\MemoryUsage\Helpers\MemoryHelper;
use audunru\MemoryUsage\Helpers\TimeHelper;
use audunru\MemoryUsage\Tests\TestCase;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Mockery\MockInterface;

class DeferredCallbackTest extends TestCase
{
    private static bool $deferredRan = false;

    protected function setUp(): void
    {
        parent::setUp();

        self::$deferredRan = false;

        config([
            'memory-usage.paths' => [
                [
                    'patterns' => ['deferred'],
                    'ignore_patterns' => [],
                    'limit' => 10,
                    'slow_response_limit' => 10,
                    'channel' => null,
                    'level' => 'warning',
                ],
            ],
        ]);
    }

    protected function defineRoutes($router)
    {
        $router->get('/deferred', function () {
            defer(function () {
                self::$deferredRan = true;
            });

            return 'ok';
        });
    }

    public function test_it_measures_memory_usage_before_deferred_callbacks_run()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturnUsing(fn () => self::$deferredRan ? 11 : 0);
        });

        $this->mock(TimeHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getResponseTime')
                ->andReturn(0);
        });

        Log::shouldReceive('channel')->never();

        $this->sendAndTerminate('/deferred');

        $this->assertTrue(self::$deferredRan);
    }

    public function test_it_measures_response_time_before_deferred_callbacks_run()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturn(0);
        });

        $this->mock(TimeHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getResponseTime')
                ->andReturnUsing(fn () => self::$deferredRan ? 11 : 0);
        });

        Log::shouldReceive('channel')->never();

        $this->sendAndTerminate('/deferred');

        $this->assertTrue(self::$deferredRan);
    }

    /**
     * Handle, send and terminate a request in the same order as Application::handleRequest().
     */
    private function sendAndTerminate(string $uri): void
    {
        $kernel = $this->app->make(Kernel::class);
        $request = Request::create($uri);

        $response = $kernel->handle($request);

        ob_start();
        $response->send();
        ob_end_clean();

        $kernel->terminate($request, $response);
    }
}
