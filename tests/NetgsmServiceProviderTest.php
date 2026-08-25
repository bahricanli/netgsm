<?php

namespace NotificationChannels\Netgsm\Test;

class NetgsmServiceProviderTest extends TestCase
{
    /** @test */
    public function it_registers_its_services()
    {
        $this->assertTrue($this->app->bound('netgsm-sms'));
        $this->assertTrue($this->app->bound(\BahriCanli\Netgsm\Http\Clients\NetgsmClientInterface::class));
    }
}
