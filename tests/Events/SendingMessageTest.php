<?php

namespace NotificationChannels\JetSMS\Test\Events;

use Mockery as M;
use NotificationChannels\Netgsm\Test\TestCase;
use BahriCanli\Netgsm\ShortMessage;
use NotificationChannels\Netgsm\Events\SendingMessage;

class SendingMessageTest extends TestCase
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

        $event = new SendingMessage($shortMessage);

        $this->assertInstanceOf(SendingMessage::class, $event);
        $this->assertEquals($shortMessage, $event->message);
    }
}
