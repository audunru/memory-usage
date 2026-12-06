<?php

namespace audunru\MemoryUsage\Tests\Feature;

use audunru\MemoryUsage\Helpers\MemoryHelper;
use audunru\MemoryUsage\Helpers\TimeHelper;
use audunru\MemoryUsage\Tests\TestCase;
use Illuminate\Log\Logger;
use Illuminate\Support\Facades\Log;
use Mockery\MockInterface;

class MemoryUsageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'memory-usage.enabled' => true,
            'memory-usage.paths' => [
                [
                    'patterns' => ['include*'],
                    'ignore_patterns' => ['include/higher*', 'include/lower*'],
                    'limit' => 10,
                    'channel' => null,
                    'level' => 'warning',
                ],
                [
                    'patterns' => ['include/higher'],
                    'ignore_patterns' => [],
                    'limit' => 50,
                    'channel' => null,
                    'level' => 'warning',
                ],
                [
                    'patterns' => ['include/lower'],
                    'ignore_patterns' => [],
                    'limit' => 1,
                    'channel' => null,
                    'level' => 'warning',
                ],
                [
                    'patterns' => ['include*'],
                    'ignore_patterns' => [],
                    'limit' => 100,
                    'channel' => 'slack',
                    'level' => 'emergency',
                ],
                [
                    'patterns' => ['header*'],
                    'ignore_patterns' => [],
                    'limit' => 10,
                    'channel' => null,
                    'level' => 'warning',
                    'header' => [
                        'environments' => ['testing'],
                    ],
                ],
            ],
            'memory-usage.ignore_patterns' => [
                'ignore*',
            ],
        ]);

        $this->mock(TimeHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getResponseTime')
                ->andReturn(1000);
        });
    }

    public function test_it_logs_warning_to_default_channel()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturn(11);
        });

        $mockLogger = $this->mock(Logger::class, function (MockInterface $mock) {
            $mock->shouldReceive('log')
                ->once()
                ->with('warning', 'Maximum memory 11.00 MiB used during request for /include/test is greater than limit of 10.00 MiB');
            $mock->shouldReceive('log')
                ->once()
                ->with('error')
                ->never();
        });

        Log::shouldReceive('channel')
            ->once()
            ->with(null)
            ->andReturn($mockLogger);

        Log::shouldReceive('channel')
            ->with('slack')
            ->never();

        $this->get('/include/test');
    }

    public function test_it_logs_warning_to_default_channel_for_higher_limit_route()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturn(51);
        });

        $mockLogger = $this->mock(Logger::class, function (MockInterface $mock) {
            $mock->shouldReceive('log')
                ->once()
                ->with('warning', 'Maximum memory 51.00 MiB used during request for /include/higher is greater than limit of 50.00 MiB');
            $mock->shouldReceive('log')
                ->once()
                ->with('error')
                ->never();
        });

        Log::shouldReceive('channel')
            ->once()
            ->with(null)
            ->andReturn($mockLogger);

        Log::shouldReceive('channel')
            ->with('slack')
            ->never();

        $this->get('/include/higher');
    }

    public function test_it_logs_warning_to_default_channel_for_lower_limit_route()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturn(2);
        });

        $mockLogger = $this->mock(Logger::class, function (MockInterface $mock) {
            $mock->shouldReceive('log')
                ->once()
                ->with('warning', 'Maximum memory 2.00 MiB used during request for /include/lower is greater than limit of 1.00 MiB');
            $mock->shouldReceive('log')
                ->once()
                ->with('error')
                ->never();
        });

        Log::shouldReceive('channel')
            ->once()
            ->with(null)
            ->andReturn($mockLogger);

        Log::shouldReceive('channel')
            ->with('slack')
            ->never();

        $this->get('/include/lower');
    }

    public function test_it_logs_emergency_to_slack_channel()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturn(101);
        });

        $mockLogger = $this->mock(Logger::class, function (MockInterface $mock) {
            $mock->shouldReceive('log')
                ->once()
                ->with('warning', 'Maximum memory 101.00 MiB used during request for /include/test is greater than limit of 10.00 MiB');
            $mock->shouldReceive('log')
                ->once()
                ->with('emergency', 'Maximum memory 101.00 MiB used during request for /include/test is greater than limit of 100.00 MiB');
        });

        Log::shouldReceive('channel')
            ->once()
            ->with(null)
            ->andReturn($mockLogger);

        Log::shouldReceive('channel')
            ->once()
            ->with('slack')
            ->andReturn($mockLogger);

        $this->get('/include/test');
    }

    public function test_it_excludes_path()
    {
        Log::shouldReceive('channel')->never();

        $this->get('/exclude');
    }

    public function test_it_ignores_path()
    {
        Log::shouldReceive('channel')->never();

        $this->get('/ignore');
    }

    public function test_it_adds_header_to_response()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturn(1);
        });

        $response = $this->get('/header');

        $response->assertHeader('memory-usage', '1');
    }

    public function test_it_adds_header_to_response_returned_by_earlier_global_middleware()
    {
        $this->mock(MemoryHelper::class, function (MockInterface $mock) {
            $mock->shouldReceive('getPeakUsage')
                ->andReturn(1);
        });

        $response = $this->call('POST', '/header', server: ['CONTENT_LENGTH' => PHP_INT_MAX]);

        $response->assertStatus(413);
        $response->assertHeader('memory-usage', '1');
    }

    public function test_it_does_not_add_header_to_path_in_ignore_patterns_of_rule()
    {
        config([
            'memory-usage.paths' => [
                [
                    'patterns' => ['header*'],
                    'ignore_patterns' => ['header/ignored'],
                    'header' => [
                        'environments' => ['testing'],
                    ],
                ],
            ],
        ]);

        $response = $this->get('/header/ignored');

        $response->assertHeaderMissing('memory-usage');
    }

    public function test_it_does_not_add_header_to_response()
    {
        $response = $this->get('/no-header');

        $response->assertHeaderMissing('memory-usage');
    }

    // TODO: Service provider has already loaded and enabled the listener
    // public function testItCanBeDisabled()
    // {
    //     config([
    //         'memory-usage.enabled'    => false,
    //     ]);

    //     Log::shouldReceive('channel')
    //         ->never();

    //     $this->get('/test');
    // }
}
