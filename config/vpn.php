<?php

return [

    /*
    |--------------------------------------------------------------------------
    | VPN Allowed IPs
    |--------------------------------------------------------------------------
    |
    | Comma-separated list of IP addresses and CIDR ranges allowed to access
    | the application, e.g. "10.8.0.0/24,203.0.113.10,2001:db8::/32".
    | When empty, the restriction is disabled and all requests are allowed.
    |
    */

    'allowed_ips' => array_values(array_filter(
        array_map('trim', explode(',', (string) env('VPN_ALLOWED_IPS', ''))),
        fn (string $ip) => $ip !== ''
    )),

];
