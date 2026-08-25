<?php

namespace NotificationChannels\JetSMS\Test\Events;

use Mockery as M;
use NotificationChannels\Netgsm\Test\TestCase;
use BahriCanli\Netgsm\ShortMessageCollection;
use NotificationChannels\Netgsm\Events\SendingMessages;

class SendingMessagesTest extends TestCase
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
        $shortMessageCollection = M::mock(ShortMessageCollection::class);

        $event = new SendingMessages($shortMessageCollection);

        $this->assertInstanceOf(SendingMessages::class, $event);
        $this->assertEquals($shortMessageCollection, $event->messages);
    }
}
