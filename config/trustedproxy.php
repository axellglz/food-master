<?php

return [

    # Proxies (Cloudflare, Nginx, balanceador del hosting...) de los que se acepta la cabecera X-Forwarded-Proto.
    # IPs separadas por comas, o '*' SOLO si a la app no se puede llegar sin pasar por el proxy.
    'proxies' => env('TRUSTED_PROXIES'),

];
