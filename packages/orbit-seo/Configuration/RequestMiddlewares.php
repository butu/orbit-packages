<?php

declare(strict_types=1);

use Butu\OrbitSeo\Robots\Infrastructure\Http\RobotsTxtMiddleware;

return [
    'frontend' => [
        'butu/orbit-seo/robots-txt' => [
            'target' => RobotsTxtMiddleware::class,
            'after' => [
                'typo3/cms-frontend/site',
            ],
            'before' => [
                'typo3/cms-frontend/static-route-resolver',
            ],
        ],
    ],
];
