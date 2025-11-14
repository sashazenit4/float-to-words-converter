<?php

class LanguageConfig
{
    private string $languageCode;
    private string $centSingular;
    private string $centPlural;
    private string $centGenitivePlural;
    
    public function __construct(
        string $languageCode,
        string $centSingular,
        string $centPlural,
        string $centGenitivePlural
    ) {
        $this->languageCode = $languageCode;
        $this->centSingular = $centSingular;
        $this->centPlural = $centPlural;
        $this->centGenitivePlural = $centGenitivePlural;
    }
    
    public function getLanguageCode(): string
    {
        return $this->languageCode;
    }
    
    public function getCentSingular(): string
    {
        return $this->centSingular;
    }
    
    public function getCentPlural(): string
    {
        return $this->centPlural;
    }
    
    public function getCentGenitivePlural(): string
    {
        return $this->centGenitivePlural;
    }
    
    public static function english(): self
    {
        return new self('en', 'cent', 'cents', 'cents');
    }
    
    public static function russian(): self
    {
        return new self('ru', 'копейка', 'копейки', 'копеек');
    }
}

