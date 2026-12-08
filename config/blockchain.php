<?php

return [
    'network_name' => env('BLOCKCHAIN_NETWORK_NAME', 'Arbitrum Sepolia'),
    'chain_id' => (int) env('BLOCKCHAIN_CHAIN_ID', 421614),
    'chain_id_hex' => env('BLOCKCHAIN_CHAIN_ID_HEX', '0x66eee'),
    'rpc_url' => env('BLOCKCHAIN_RPC_URL', 'https://sepolia-rollup.arbitrum.io/rpc'),
    'explorer_url' => env('BLOCKCHAIN_EXPLORER_URL', 'https://sepolia.arbiscan.io'),
    'currency_symbol' => env('BLOCKCHAIN_CURRENCY_SYMBOL', 'ETH'),
    'contract_address' => env('SMART_CONTRACT_ADDRESS', ''),
];
