<?php

namespace audunru\MemoryUsage\Tests\Feature;

use audunru\MemoryUsage\Helpers\MemoryHelper;
use audunru\MemoryUsage\Helpers\TimeHelper;
use audunru\MemoryUsage\Tests\TestCase;
use Illuminate\Log\Logger;
use Illuminate\Support\Facades\Log;
use Mockery\MockInterface;

class TerminateOrderTest extends TestCase
{
    private static bool $slowResponseLogged = false;

    protected function setUp(): void
    {
        parent::setUp();

        self::$slowResponseLogged = false;

        config([
            'memory-usage.paths' => [
                [
                    'patterns' => ['ordered'],
                    'ignore_patterns' => [],
                    'limit' => 10,
                    'slow_response_limit' => 10,
                    'channel' => null,
                    'level' => 'warning',
                ],
            ],
        ]);
    }

    public function test_it_measures_memory_usage_before_slow_response_is_logged()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturnUsing(fn () => self::$slowResponseLogged ? 11 : 0);
        });

        $this->mock(TimeHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getResponseTime')
                ->andReturn(11);
        });

        $mockLogger = $this->mock(Logger::class, function (MockInterface $mock) {
            $mock->shouldReceive('log')
                ->once()
                ->with('warning', 'Response time 11.00 s for /ordered is greater than limit of 10.00 s')
                ->andReturnUsing(function () {
                    self::$slowResponseLogged = true;
                });
        });

        Log::shouldReceive('channel')
            ->once()
            ->with(null)
            ->andReturn($mockLogger);

        $this->get('/ordered');

        $this->assertTrue(self::$slowResponseLogged);
    }
}
