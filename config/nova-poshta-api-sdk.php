<?php

return [
    'base_url' => env('NOVA_POSHTA_API_BASE_URL', 'https://api.novaposhta.ua/v2.0/json/'),

    'timeout_seconds' => (int) env('NOVA_POSHTA_API_TIMEOUT_SECONDS', 15),
];
