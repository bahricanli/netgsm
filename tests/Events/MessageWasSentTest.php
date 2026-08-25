<?php

namespace NotificationChannels\JetSMS\Test\Events;

use Mockery as M;
use NotificationChannels\Netgsm\Test\TestCase;
use BahriCanli\Netgsm\ShortMessage;
use NotificationChannels\Netgsm\Events\MessageWasSent;
use BahriCanli\Netgsm\Http\Responses\NetgsmResponseInterface;

class MessageWasSentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function tearDown(): void
    {
        M::close();

        parent::tearDown();
    }

    public function test_it_constructs()
    {
        $shortMessage = M::mock(ShortMessage::class);
        $response = M::mock(NetgsmResponseInterface::class);

        $event = new MessageWasSent($shortMessage, $response);

        $this->assertInstanceOf(MessageWasSent::class, $event);
        $this->assertEquals($shortMessage, $event->message);
        $this->assertEquals($response, $event->response);
    }
}
