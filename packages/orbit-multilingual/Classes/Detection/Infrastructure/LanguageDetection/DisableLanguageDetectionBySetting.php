<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Detection\Infrastructure\LanguageDetection;

use Butu\OrbitMultilingual\Detection\Infrastructure\Site\MultilingualSettings;
use Lochmueller\LanguageDetection\Event\CheckLanguageDetectionEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;

/**
 * Switches the browser language redirect off per site via the site setting orbitMultilingual.detection.enabled.
 */
final readonly class DisableLanguageDetectionBySetting
{
    #[AsEventListener('orbit-multilingual/detection-setting')]
    public function __invoke(CheckLanguageDetectionEvent $event): void
    {
        if (!MultilingualSettings::fromSite($event->getSite())->detectionEnabled) {
            $event->disableLanguageDetection();
        }
    }
}
