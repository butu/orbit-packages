<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Detection\Infrastructure\Site;

use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteInterface;

/**
 * Site settings of the orbit-multilingual set, with the set defaults for sites that do not use the set.
 */
final readonly class MultilingualSettings
{
    public const string DEFAULT_COOKIE_NAME = 'orbit_lang';

    // Setting types only check length, so a name that would break the cookie header falls back here.
    private const string COOKIE_NAME_PATTERN = '/^[A-Za-z0-9_-]+$/';

    public function __construct(
        public string $cookieName = self::DEFAULT_COOKIE_NAME,
        public bool $detectionEnabled = true,
    ) {}

    public static function fromSite(SiteInterface $site): self
    {
        if (!$site instanceof Site) {
            return new self();
        }
        $settings = $site->getSettings();
        $cookieName = $settings->get('orbitMultilingual.cookieName', self::DEFAULT_COOKIE_NAME);
        return new self(
            is_string($cookieName) && preg_match(self::COOKIE_NAME_PATTERN, $cookieName) === 1 ? $cookieName : self::DEFAULT_COOKIE_NAME,
            $settings->get('orbitMultilingual.detection.enabled', true) !== false,
        );
    }
}
