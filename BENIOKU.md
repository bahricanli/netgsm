# Laravel için Netgsm Bildirim Kanalı

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bahricanli/Netgsm.svg?style=flat-square)](https://packagist.org/packages/bahricanli/Netgsm)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)
[![Tests](https://img.shields.io/github/actions/workflow/status/bahricanli/netgsm/tests.yml?branch=master&style=flat-square&label=tests)](https://github.com/bahricanli/netgsm/actions/workflows/tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/bahricanli/Netgsm.svg?style=flat-square)](https://packagist.org/packages/bahricanli/Netgsm)

Bu paket, Laravel 8 - 13 ile [Netgsm](http://www.Netgsm.com) üzerinden bildirim (SMS) göndermeyi kolaylaştırır.

For the English version: [README](README.md)

## İçindekiler

- [Gereksinimler](#gereksinimler)
- [Kurulum](#kurulum)
    - [Netgsm Servisinin Kurulması](#netgsm-servisinin-kurulması)
    - [Netgsm SMS API v3](#netgsm-sms-api-v3-https-bearer-token)
- [Kullanım](#kullanım)
    - [Metotlar](#metotlar)
    - [Olaylar](#olaylar)
- [Değişiklik Listesi](#değişiklik-listesi)
- [Test](#test)
- [Güvenlik](#güvenlik)
- [Katkıda Bulunmak](#katkıda-bulunmak)
- [Jenerik](#jenerik)
- [Lisans](#lisans)

## Gereksinimler

- PHP 7.4 veya üzeri (PHP 8.4'e kadar test edildi)
- Laravel 8.x, 9.x, 10.x, 11.x, 12.x veya 13.x

## Kurulum

Bu paket composer ile kurulabilir:

``` bash
composer require bahricanli/netgsm
```

Servis sağlayıcı ve `Netgsm` takma adı (alias), Laravel'in paket otomatik keşfi (auto-discovery) ile kendiliğinden kaydedilir.
Otomatik keşfi kapattıysanız bunları elle kaydedin:

```php
/*
 * Package Service Providers...
 */

NotificationChannels\Netgsm\NetgsmServiceProvider::class,
```

Kanalın kendisi bu takma adı kullandığı için kaydedilmesi zorunludur:

```php
'Netgsm' => NotificationChannels\Netgsm\Netgsm::class,
```

### Netgsm Servisinin Kurulması

İstediğiniz istemciyi, kullanıcı adını, şifreyi, gönderici adını (originator) ve istek zaman aşımını
`config/services.php` dosyanıza ekleyin:

```php
...
    'netgsm' => [
        'client'     => 'http', // ya da xml
        'http'       => [
            'endpoint' => 'https://service.jetsms.com.tr/SMS-Web/HttpSmsSend',
        ],
        'xml'        => [
            'endpoint' => 'www.biotekno.biz:8080/SMS-Web/xmlsms',
        ],
        'username'   => '',
        'password'   => '',
        'originator' => "", // Gönderici adı.
        'timeout'    => 60,
    ],
...
```

### Netgsm SMS API v3 (HTTPS, Bearer token)

Eski HTTP/XML API'leri (kullanıcı kodu + şifre) Netgsm tarafından kapatılmaktadır. v3 istemcisini kullanın:

```php
    'netgsm' => [
        'client'     => 'v3',
        'api_key'    => env('NETGSM_API_KEY'), // Abonelik İşlemleri > Alt Kullanıcı Hesapları > API Anahtarı
        'originator' => env('NETGSM_ORGINATOR'), // Kayıtlı gönderici adı, büyük/küçük harf duyarlı.
        'encoding'   => 'DEFAULT', // ya da TURKISH, UNICODE
        'timeout'    => 30,
        // 'base_url' => 'https://ext-api.netgsm.com.tr', // isteğe bağlı
        // 'auth_url' => 'https://ext-api.netgsm.com.tr', // isteğe bağlı
    ],
```

Erişim token'ı API anahtarıyla alınır, Laravel cache'inde saklanır
(tüm worker'lar tarafından paylaşılır, kilit altında yenilenir) ve 401 sonrası bir kez yenilenir.
En az bir alıcı kabul edildiyse `$response->isSuccessful()` true döner;
aksi halde `statusCode()` API hata kodunu, `message()` ise ayrıntıyı verir.

## Kullanım

Kanalı bildirimin `via()` metodunda kullanabilirsiniz:

```php
use NotificationChannels\Netgsm\NetgsmChannel;
use NotificationChannels\Netgsm\NetgsmMessage;

class ResetPasswordWasRequested extends Notification
{
    /**
     * Bildirimin gönderim kanallarını döndürür.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [NetgsmChannel::class];
    }

    /**
     * Bildirimin Netgsm temsilini döndürür.
     *
     * @param  mixed  $notifiable
     * @return string|\NotificationChannels\Netgsm\NetgsmMessage
     */
    public function toNetgsm($notifiable) {
        return "Test bildirimi";
        // Ya da
        return new ShortMessage($notifiable->phone_number, 'Test bildirimi');
    }
}
```

Bildirim alacak sınıflara (ör. User) Netgsm için özel metodu eklemeyi unutmayın:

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

### Metotlar

Netgsm, kısa mesaj göndermek için doğrudan da kullanılabilir.

Örnekler:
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

Daha fazla bilgi için [Netgsm-php](https://github.com/bahricanli/netgsm-php) dokümanına bakın.

### Olaylar

Netgsm bildirim kanalı, SMS mesajları hakkında gerekli bilgiyi sağlayan olaylarla birlikte gelir.

1. **Message Was Sent** (`NotificationChannels\Netgsm\Events\MessageWasSent`)
2. **Messages Were Sent** (`NotificationChannels\Netgsm\Events\MessagesWereSent`)
3. **Sending Message** (`NotificationChannels\Netgsm\Events\SendingMessage`)
4. **Sending Messages** (`NotificationChannels\Netgsm\Events\SendingMessages`)

Örnek:

```php
namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Netgsm\Events\MessageWasSent;

class SentMessageHandler
{
    /**
     * Olayı işler.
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

### Notlar

İstemci `http` olarak ayarlanmışsa `$response->groupId()` BadMethodCallException fırlatır.
İstemci `xml` olarak ayarlanmışsa `$response->messageReportIdentifiers()` BadMethodCallException fırlatır.

İstemci ayarını değiştirirken dikkatli olun.

## Değişiklik Listesi

Yakın zamanda neyin değiştiğini görmek için [CHANGELOG](CHANGELOG.md) dosyasına bakın.

## Test

``` bash
$ composer test
```

## Güvenlik

Güvenlikle ilgili bir sorun bulursanız, lütfen sorun takipçisini kullanmak yerine bahri@bahri.info adresine e-posta gönderin.

## Katkıda Bulunmak

Ayrıntılar için [CONTRIBUTING](CONTRIBUTING.md) dosyasına bakın.

## Jenerik

- [Bahri Meriç Canlı](https://github.com/bahricanli)
- [Tüm Katkıda Bulunanlar](../../contributors)

## Lisans

MIT Lisansı (MIT). Daha fazla bilgi için [Lisans Dosyası](LICENSE.md) dosyasına bakın.
