<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Meta\Dto;

/**
 * Meta data a project contributes for the current page. Empty values fall back to the page record.
 */
final readonly class PageMeta
{
    public function __construct(
        public string $title = '',
        public string $description = '',
        public string $image = '',
        public string $type = '',
    ) {}

    public function withTitle(string $title): self
    {
        return new self($title, $this->description, $this->image, $this->type);
    }

    public function withDescription(string $description): self
    {
        return new self($this->title, $description, $this->image, $this->type);
    }

    // Absolute URL of the share image.
    public function withImage(string $image): self
    {
        return new self($this->title, $this->description, $image, $this->type);
    }

    // Open Graph type, e.g. "article".
    public function withType(string $type): self
    {
        return new self($this->title, $this->description, $this->image, $type);
    }
}
