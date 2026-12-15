<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\NotFound\Infrastructure\ErrorHandling;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Error\PageErrorHandler\PageContentErrorHandler;
use TYPO3\CMS\Core\Http\Uri;

/**
 * Renders the "page not found" page type of the configured page in the request language.
 * The design lives in a Fluid template, so the error page needs no page record or content.
 */
class NotFoundErrorHandler extends PageContentErrorHandler
{
    // Must match typeNum of the notFoundPage PAGE object in the site set TypoScript.
    public const int PAGE_TYPE = 1404;

    /**
     * @param array<mixed> $urlParams
     */
    #[\Override]
    protected function resolveUrl(ServerRequestInterface $request, array $urlParams): string
    {
        $uri = new Uri(parent::resolveUrl($request, $urlParams));
        return (string)$uri->withQuery('type=' . self::PAGE_TYPE);
    }

    // The parent drops all query params of the sub-request, but routing reads the page type from them.
    #[\Override]
    protected function sendSubRequest(ServerRequestInterface $request, int $pageId, ServerRequestInterface $originalRequest): ResponseInterface
    {
        return parent::sendSubRequest($request->withQueryParams(['type' => (string)self::PAGE_TYPE]), $pageId, $originalRequest);
    }
}
