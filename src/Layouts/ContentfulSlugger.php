<?php

namespace App\Layouts;

use Netgen\Layouts\Contentful\Entity\ContentfulEntry;
use Netgen\Layouts\Contentful\Routing\EntrySluggerInterface;
use Netgen\Layouts\Contentful\Routing\EntrySlugger\FilterSlugTrait;

class ContentfulSlugger implements EntrySluggerInterface
{
    use FilterSlugTrait;

    public function getSlug(ContentfulEntry $contentfulEntry): string
    {
        return match ($contentfulEntry->getContentType()->getId()) {
            'skill' => '/skills/' . $this->filterSlug($contentfulEntry->get('title')),
            'advertisement'    => '/ad',
            default => throw new \Exception('Invalid type'),
        };

    }

}