<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Detection\Infrastructure\LanguageDetection;

use Lochmueller\LanguageDetection\Event\CheckLanguageDetectionEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;

/**
 * Error pages are rendered by a sub-request to the site root; a language redirect there would break the error
 * page. Its language already follows the failed request.
 */
final readonly class SkipLanguageDetectionForErrorPages
{
    #[AsEventListener('orbit-multilingual/skip-error-pages')]
    public function __invoke(CheckLanguageDetectionEvent $event): void
    {
        if ($event->getRequest()->getAttribute('originalRequest') !== null) {
            $event->disableLanguageDetection();
        }
    }
}
