<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Detection\Infrastructure\LanguageDetection;

use Butu\OrbitMultilingual\Detection\Domain\LanguagePreference;
use Butu\OrbitMultilingual\Detection\Infrastructure\Site\MultilingualSettings;
use Lochmueller\LanguageDetection\Domain\Collection\LocaleCollection;
use Lochmueller\LanguageDetection\Domain\Model\Dto\LocaleValueObject;
use Lochmueller\LanguageDetection\Event\DetectUserLanguagesEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;

/**
 * The language remembered by the language switch (cookie) wins over the detected browser languages.
 */
final readonly class RememberedLanguageDetect
{
    #[AsEventListener(
        identifier: 'orbit-multilingual/remembered-language',
        after: 'languageDetectionBrowserLanguageDetect,languageDetectionGeoPluginDetect,languageDetectionMaxMindDetect',
    )]
    public function __invoke(DetectUserLanguagesEvent $event): void
    {
        $site = $event->getSite();
        $cookieName = MultilingualSettings::fromSite($site)->cookieName;
        $remembered = $event->getRequest()->getCookieParams()[$cookieName] ?? '';
        $siteLanguageCodes = array_map(
            static fn(SiteLanguage $language): string => $language->getLocale()->getLanguageCode(),
            $site->getLanguages(),
        );
        // A cookie of a language the site does not have must not replace the browser languages.
        if (!in_array($remembered, $siteLanguageCodes, true)) {
            $remembered = '';
        }
        $browserLocales = array_values(array_map(
            static fn(LocaleValueObject $locale): string => $locale->getLocale(),
            $event->getUserLanguages()->toArray(),
        ));

        $languages = new LocaleCollection();
        foreach (LanguagePreference::resolve($remembered, $browserLocales) as $code) {
            $languages->add(new LocaleValueObject($code));
        }
        $event->setUserLanguages($languages);
    }
}
