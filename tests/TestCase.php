<?php

namespace NotificationChannels\Netgsm\Test;

use NotificationChannels\Netgsm\NetgsmServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app)
    {
        return [NetgsmServiceProvider::class];
    }
}
