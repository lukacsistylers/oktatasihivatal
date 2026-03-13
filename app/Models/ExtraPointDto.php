<?php

declare(strict_types=1);

namespace App\Models;

class ExtraPointDto
{
    public string $category; // 'Nyelvvizsga'

    public string $type;     // 'B2' vagy 'C1'

    public string $language; // 'angol', 'német', stb.

    public function __construct(string $category, string $type, string $language)
    {
        $this->category = strtolower($category);
        $this->type = strtoupper($type);
        $this->language = strtolower($language);
    }
}
