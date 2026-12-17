# Netgsm Notification Channel For Laravel

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bahricanli/Netgsm.svg?style=flat-square)](https://packagist.org/packages/bahricanli/Netgsm)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)
[![Tests](https://img.shields.io/github/actions/workflow/status/bahricanli/netgsm/tests.yml?branch=master&style=flat-square&label=tests)](https://github.com/bahricanli/netgsm/actions/workflows/tests.yml)
[![StyleCI](https://styleci.io/repos/74304440/shield?branch=master)](https://styleci.io/repos/74304440)
[![SensioLabsInsight](https://img.shields.io/sensiolabs/i/ce5f111f-1be4-4848-a87d-7b2570d153d4.svg?style=flat-square)](https://insight.sensiolabs.com/projects/ce5f111f-1be4-4848-a87d-7b2570d153d4)
[![Quality Score](https://img.shields.io/scrutinizer/g/bahricanli/Netgsm.svg?style=flat-square)](https://scrutinizer-ci.com/g/bahricanli/Netgsm)
[![Code Coverage](https://img.shields.io/scrutinizer/coverage/g/bahricanli/Netgsm/master.svg?style=flat-square)](https://scrutinizer-ci.com/g/bahricanli/Netgsm/?branch=master)
[![Total Downloads](https://img.shields.io/packagist/dt/bahricanli/Netgsm.svg?style=flat-square)](https://packagist.org/packages/bahricanli/Netgsm)

This package makes it easy to send notifications using [Netgsm](http://www.Netgsm.com) with Laravel 8 - 13.

🇹🇷 Türkçe dokümantasyon: [BENIOKU](BENIOKU.md)

## Requirements

- PHP 7.4 or higher (tested up to PHP 8.4)
- Laravel 8.x, 9.x, 10.x, 11.x, 12.x or 13.x

## Contents

- [Requirements](#requirements)
- [Installation](#installation)
    - [Setting up the Netgsm service](#setting-up-the-Netgsm-service)
- [Usage](#usage)
    - [Available methods](#available-methods)
    - [Available events](#available-events)
- [Changelog](#changelog)
- [Testing](#testing)
- [Security](#security)
- [Contributing](#contributing)
- [Credits](#credits)
- [License](#license)


## Installation

You can install this package via composer:

``` bash
composer require bahricanli/netgsm
```

The service provider and the `Netgsm` alias are registered automatically via Laravel's package auto-discovery.
If you have disabled auto-discovery, register them manually:

```php
/*
 * Package Service Providers...
 */

NotificationChannels\Netgsm\NetgsmServiceProvider::class,
```

The alias is required because the channel itself uses it:

```php
'Netgsm' => NotificationChannels\Netgsm\Netgsm::class,
```

### Setting up the Netgsm service

Add your desired client, username, password, originator (outbox name, sender name) and request timeout
configuration to your `config/services.php` file:
                                                                     
```php
...
    'netgsm' => [
        'client'     => 'http', // or xml
        'http'       => [
            'endpoint' => 'https://service.jetsms.com.tr/SMS-Web/HttpSmsSend',
        ],
        'xml'        => [
            'endpoint' => 'www.biotekno.biz:8080/SMS-Web/xmlsms',
        ],
        'username'   => '',
        'password'   => '',
        'originator' => "", // Sender name.
        'timeout'    => 60,
    ],
...
```

### Netgsm SMS API v3 (HTTPS, Bearer token)

The old HTTP/XML APIs (usercode + password) are being shut down by Netgsm. Use the v3 client:

```php
    'netgsm' => [
        'client'     => 'v3',
        'api_key'    => env('NETGSM_API_KEY'), // Abonelik Islemleri > Alt Kullanici Hesaplari > API Anahtari
        'originator' => env('NETGSM_ORGINATOR'), // Registered sender, case sensitive.
        'encoding'   => 'DEFAULT', // or TURKISH, UNICODE
        'timeout'    => 30,
        // 'base_url' => 'https://ext-api.netgsm.com.tr', // optional
        // 'auth_url' => 'https://ext-api.netgsm.com.tr', // optional
    ],
```

The access token is fetched with the API key, cached in the Laravel cache
(shared by all workers, renewed under a lock) and renewed once after a 401.
`$response->isSuccessful()` is true when at least one recipient was accepted;
otherwise `statusCode()` holds the API error code and `message()` the detail.

## Usage

Now you can use the channel in your via() method inside the notification:

```php
use NotificationChannels\Netgsm\NetgsmChannel;
use NotificationChannels\Netgsm\NetgsmMessage;

class ResetPasswordWasRequested extends Notification
{
    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [NetgsmChannel::class];
    }
    
    /**
     * Get the Netgsm representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return string|\NotificationChannels\Netgsm\NetgsmMessage
     */
    public function toNetgsm($notifiable) {
        return "Test notification";
        // Or
        return new ShortMessage($notifiable->phone_number, 'Test notification');
    }
}
```

Don't forget to place the dedicated method for Netgsm inside your notifiables. (e.g. User)

```php
class User extends Authenticatable
{
    use Notifiable;
    
    public function routeNotificationForNetgsm()
    {
        return "905123456789";
    }
}
```

### Available methods

Netgsm can also be used directly to send short messages.

Examples:
```php
Netgsm::sendShortMessage($to, $message);
Netgsm::sendShortMessages([[
    'recipient' => $to,
    'message'   => $message,
], [
    'recipient' => $anotherTo,
    'message'   => $anotherMessage,
]]);
```

see: [Netgsm-php](https://github.com/bahricanli/netgsm-php) documentation for more information.

### Available events

Netgsm Notification channel comes with handy events which provides the required information about the SMS messages.

1. **Message Was Sent** (`NotificationChannels\Netgsm\Events\MessageWasSent`)
2. **Messages Were Sent** (`NotificationChannels\Netgsm\Events\MessageWasSent`)
3. **Sending Message** (`NotificationChannels\Netgsm\Events\SendingMessage`)
4. **Sending Messages** (`NotificationChannels\Netgsm\Events\SendingMessages`)

Example:

```php
namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Netgsm\Events\MessageWasSent;

class SentMessageHandler
{
    /**
     * Handle the event.
     *
     * @param  MessageWasSent  $event
     * @return void
     */
    public function handle(MessageWasSent $event)
    {
        $response = $event->response;
        $message = $event->message;
    }
}
```

### Notes

$response->groupId() will throw BadMethodCallException if the client is set to 'http'. 
$response->messageReportIdentifiers() will throw BadMethodCallException if the client is set to 'xml'.

change client configuration with caution.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information what has changed recently.

## Testing

``` bash
$ composer test
```

## Security

If you discover any security related issues, please email bahri@bahri.info instead of using the issue tracker.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Credits

- [Bahri Meriç Canlı](https://github.com/bahricanli)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
