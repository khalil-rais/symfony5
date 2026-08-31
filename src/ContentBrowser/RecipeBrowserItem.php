<?php

namespace App\ContentBrowser;

use Netgen\ContentBrowser\Item\ItemInterface;
use App\Entity\Recipe;

class RecipeBrowserItem implements ItemInterface
{
    public function __construct(private Recipe $recipe)
    {

    }

    public function getValue()
    {
        return $this->recipe->getId();
    }

    public function getName(): string
    {
        return $this->recipe->getName();
    }

    public function isVisible(): bool
    {
        return true;
    }

    public function isSelectable(): bool
    {
        return true;
    }

    public function getRecipe(): Recipe
    {
        return $this->recipe;
    }
}