<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Filters extends BaseConfig
{
    /**
     * Aliases for easy reference.
     */
    public array $aliases = [
        'csrf'          => \CodeIgniter\Filters\CSRF::class,
        'toolbar'       => \CodeIgniter\Filters\DebugToolbar::class,
        'honeypot'      => \CodeIgniter\Filters\Honeypot::class,
        'invalidchars'  => \CodeIgniter\Filters\InvalidChars::class,
        'secureheaders' => \CodeIgniter\Filters\SecureHeaders::class,

        // custom
       'auth' => \App\Filters\AuthFilter::class,
    ];

    /**
     * Global filters.
     * These apply automatically before and after every request.
     */
    public array $globals = [
        'before' => [
            'csrf' => ['except' => ['auth/*']],
        ],
        'after' => [
            'toolbar',
        ],
    ];

    /**
     * Method-specific filters.
     */
    public array $methods = [
    ];

    /**
     * Filters by route pattern.
     */
    public array $filters = [
        'auth' => ['before' => ['dashboard', 'dashboard/*']],
    ];
}
