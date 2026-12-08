<?php

return [
    'provider' => env('IPFS_PROVIDER', 'pinata'),

    'timeout' => (int) env('IPFS_TIMEOUT', 120),
    'connect_timeout' => (int) env('IPFS_CONNECT_TIMEOUT', 15),

    'pinata' => [
        'jwt' => env('PINATA_JWT'),

        'file_endpoint' => env(
            'PINATA_FILE_ENDPOINT',
            'https://api.pinata.cloud/pinning/pinFileToIPFS'
        ),

        'gateway' => env(
            'PINATA_GATEWAY',
            'https://gateway.pinata.cloud/ipfs'
        ),
    ],
];
