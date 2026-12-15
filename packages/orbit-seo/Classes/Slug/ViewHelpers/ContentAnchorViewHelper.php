<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Slug\ViewHelpers;

use Butu\OrbitSeo\Slug\Service\ContentAnchor;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Id attribute value of a content element that matches the links rewritten by ContentAnchorListener.
 *
 *   <div id="{orbitseo:contentAnchor(uid: data.uid, header: data.header)}">
 */
final class ContentAnchorViewHelper extends AbstractViewHelper
{
    public function __construct(private readonly ContentAnchor $contentAnchor) {}

    #[\Override]
    public function initializeArguments(): void
    {
        $this->registerArgument('uid', 'int', 'tt_content uid', true);
        $this->registerArgument('header', 'string', 'Header of the element', false, '');
    }

    public function render(): string
    {
        $uid = $this->arguments['uid'];
        $uid = is_numeric($uid) ? (int)$uid : 0;
        $header = $this->arguments['header'];
        $context = $this->renderingContext;
        $request = $context instanceof RenderingContextInterface && $context->hasAttribute(ServerRequestInterface::class)
            ? $context->getAttribute(ServerRequestInterface::class)
            : null;
        $site = $request?->getAttribute('site');
        if (!$site instanceof Site || $site->getSettings()->get('orbitSeo.anchors.beautify', false) !== true) {
            return 'c' . $uid;
        }
        return $this->contentAnchor->forElement($uid, is_string($header) ? $header : '');
    }
}
