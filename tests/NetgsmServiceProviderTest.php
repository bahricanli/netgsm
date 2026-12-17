<?php

namespace NotificationChannels\Netgsm\Test;

class NetgsmServiceProviderTest extends TestCase
{
    /** @test */
    public function test_it_registers_its_services()
    {
        $this->assertTrue($this->app->bound('netgsm-sms'));
        $this->assertTrue($this->app->bound(\BahriCanli\Netgsm\Http\Clients\NetgsmClientInterface::class));
    }

    /** @test */
    public function test_it_builds_the_v3_client()
    {
        $this->app['config']->set('services.netgsm', ['client' => 'v3', 'api_key' => 'key', 'originator' => 'LKD']);

        $this->assertInstanceOf(
            \BahriCanli\Netgsm\Http\Clients\NetgsmV3Client::class,
            $this->app->make(\BahriCanli\Netgsm\Http\Clients\NetgsmClientInterface::class)
        );
    }
}
