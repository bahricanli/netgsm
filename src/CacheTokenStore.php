<?php

namespace NotificationChannels\Netgsm;

use Illuminate\Support\Facades\Cache;
use BahriCanli\Netgsm\Http\Tokens\TokenStoreInterface;

/**
 * Keeps the Netgsm v3 access token in the Laravel cache.
 *
 * Every token request invalidates the previous token, so renewals run under a
 * cache lock and all workers share the same token.
 */
class CacheTokenStore implements TokenStoreInterface
{
    const KEY = 'netgsm.access_token';

    public function get()
    {
        return Cache::get(self::KEY);
    }

    public function put($token, $seconds)
    {
        Cache::put(self::KEY, $token, $seconds);
    }

    public function synchronized($callback)
    {
        return Cache::lock(self::KEY.'.lock', 15)->block(10, $callback);
    }
}
