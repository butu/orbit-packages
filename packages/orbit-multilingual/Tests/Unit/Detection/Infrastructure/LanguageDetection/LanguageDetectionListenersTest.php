<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Tests\Unit\Detection\Infrastructure\LanguageDetection;

use Butu\OrbitMultilingual\Detection\Infrastructure\LanguageDetection\DisableLanguageDetectionBySetting;
use Butu\OrbitMultilingual\Detection\Infrastructure\LanguageDetection\RememberedLanguageDetect;
use Butu\OrbitMultilingual\Detection\Infrastructure\LanguageDetection\SkipLanguageDetectionForErrorPages;
use Lochmueller\LanguageDetection\Domain\Collection\LocaleCollection;
use Lochmueller\LanguageDetection\Event\CheckLanguageDetectionEvent;
use Lochmueller\LanguageDetection\Event\DetectUserLanguagesEvent;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteSettings;

final class LanguageDetectionListenersTest extends TestCase
{
    #[Test]
    public function rememberedLanguageFromTheDefaultCookieWins(): void
    {
        $event = new DetectUserLanguagesEvent($this->site(), (new ServerRequest())->withCookieParams(['orbit_lang' => 'de']));
        $event->setUserLanguages(LocaleCollection::fromArray(['en-US']));

        (new RememberedLanguageDetect())($event);

        self::assertSame(['de'], $this->codes($event->getUserLanguages()));
    }

    #[Test]
    public function cookieNameFollowsTheSiteSetting(): void
    {
        $site = $this->site(['orbitMultilingual' => ['cookieName' => 'project_lang']]);
        $request = (new ServerRequest())->withCookieParams(['orbit_lang' => 'en', 'project_lang' => 'de']);
        $event = new DetectUserLanguagesEvent($site, $request);

        (new RememberedLanguageDetect())($event);

        self::assertSame(['de'], $this->codes($event->getUserLanguages()));
    }

    #[Test]
    public function cookieOfALanguageTheSiteDoesNotHaveKeepsTheBrowserLanguages(): void
    {
        $event = new DetectUserLanguagesEvent($this->site(), (new ServerRequest())->withCookieParams(['orbit_lang' => 'xx']));
        $event->setUserLanguages(LocaleCollection::fromArray(['en-US']));

        (new RememberedLanguageDetect())($event);

        self::assertSame(['en-US', 'en'], $this->codes($event->getUserLanguages()));
    }

    #[Test]
    public function withoutCookieBrowserLanguagesGetTheirBaseLanguage(): void
    {
        $event = new DetectUserLanguagesEvent($this->site(), new ServerRequest());
        $event->setUserLanguages(LocaleCollection::fromArray(['en-US']));

        (new RememberedLanguageDetect())($event);

        self::assertSame(['en-US', 'en'], $this->codes($event->getUserLanguages()));
    }

    #[Test]
    public function errorPageSubRequestsSkipDetection(): void
    {
        $request = (new ServerRequest())->withAttribute('originalRequest', new ServerRequest());
        $event = new CheckLanguageDetectionEvent($this->site(), $request);

        (new SkipLanguageDetectionForErrorPages())($event);

        self::assertFalse($event->isLanguageDetectionEnable());
    }

    #[Test]
    public function regularRequestsKeepDetection(): void
    {
        $event = new CheckLanguageDetectionEvent($this->site(), new ServerRequest());

        (new SkipLanguageDetectionForErrorPages())($event);
        (new DisableLanguageDetectionBySetting())($event);

        self::assertTrue($event->isLanguageDetectionEnable());
    }

    #[Test]
    public function siteSettingDisablesDetection(): void
    {
        $site = $this->site(['orbitMultilingual' => ['detection' => ['enabled' => false]]]);
        $event = new CheckLanguageDetectionEvent($site, new ServerRequest());

        (new DisableLanguageDetectionBySetting())($event);

        self::assertFalse($event->isLanguageDetectionEnable());
    }

    /**
     * @param array<string, mixed> $settings
     */
    private function site(array $settings = []): Site
    {
        return new Site('main', 1, [
            'base' => 'https://example.org/',
            'languages' => [
                ['languageId' => 0, 'title' => 'Deutsch', 'locale' => 'de_AT.UTF-8', 'base' => '/'],
                ['languageId' => 1, 'title' => 'English', 'locale' => 'en_US.UTF-8', 'base' => '/en/'],
            ],
        ], SiteSettings::createFromSettingsTree($settings));
    }

    /**
     * @return list<string>
     */
    private function codes(LocaleCollection $languages): array
    {
        return array_values(array_map(strval(...), $languages->toArray()));
    }
}
