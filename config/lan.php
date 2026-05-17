<?php

return [

    /*
    |--------------------------------------------------------------------------
    | LAN Configuration for EasyClinique
    |--------------------------------------------------------------------------
    |
    | These settings control how PCs in the medical cabinet communicate
    | with each other over the local network.
    |
    */

    // The port the embedded Laravel server will listen on
    'port' => (int) env('EASYCLINIQUE_SERVER_PORT', 8000),

    // Polling interval for real-time updates (milliseconds)
    // Used by client PCs to check for new data from the server
    'polling_interval' => (int) env('LAN_POLLING_INTERVAL', 3000),

    // Broadcast port for server discovery on LAN
    'discovery_port' => (int) env('LAN_DISCOVERY_PORT', 9876),

    // Whether this instance is the server (hosts the database)
    'is_server' => env('EASYCLINIQUE_MODE', 'server') === 'server',

    // Server IP address (auto-detected or manually set)
    'server_ip' => env('EASYCLINIQUE_SERVER_IP', ''),

    // MySQL Configuration for LAN mode
    'mysql' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', 3306),
        'database' => env('DB_DATABASE', 'easyclinique'),
        'username' => env('DB_USERNAME', 'easyclinique_user'),
        'password' => env('DB_PASSWORD', ''),
    ],

    // Allowed IP ranges for the local cabinet network
    'allowed_networks' => [
        '192.168.0.0/16',   // Most home/office routers
        '10.0.0.0/8',       // Private network range
        '172.16.0.0/12',    // Private network range
    ],

    // Auto-lock session after inactivity (minutes)
    'auto_lock_minutes' => (int) env('AUTO_LOCK_MINUTES', 15),

    // Enable/disable audit logging
    'audit_log' => (bool) env('AUDIT_LOG_ENABLED', true),

];
