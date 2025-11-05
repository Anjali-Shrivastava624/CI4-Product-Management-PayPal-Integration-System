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
            // CSRF will be active on all routes except auth pages
            'csrf' => ['except' => ['auth/*']],
            // 'honeypot',
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    /**
     * Method-specific filters.
     */
    public array $methods = [
        // 'post' => ['csrf'],
    ];

    /**
     * Filters by route pattern.
     */
    public array $filters = [
        // protect dashboard and related pages
        'auth' => ['before' => ['dashboard', 'dashboard/*']],
    ];
}
