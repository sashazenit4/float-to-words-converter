<?php

enum Currency: string
{
    case DOLLAR = 'dollar';
    case RUBLE = 'ruble';
    case EURO = 'euro';
    case POUND = 'pound';
    case YEN = 'yen';
    
    public function getSingularForm(string $language): string
    {
        return match($this) {
            self::DOLLAR => match($language) {
                'en' => 'dollar',
                'ru' => 'доллар',
                default => 'dollar',
            },
            self::RUBLE => match($language) {
                'en' => 'ruble',
                'ru' => 'рубль',
                default => 'ruble',
            },
            self::EURO => match($language) {
                'en' => 'euro',
                'ru' => 'евро',
                default => 'euro',
            },
            self::POUND => match($language) {
                'en' => 'pound',
                'ru' => 'фунт',
                default => 'pound',
            },
            self::YEN => match($language) {
                'en' => 'yen',
                'ru' => 'иена',
                default => 'yen',
            },
        };
    }
    
    public function getPluralForm(string $language): string
    {
        return match($this) {
            self::DOLLAR => match($language) {
                'en' => 'dollars',
                'ru' => 'долларов',
                default => 'dollars',
            },
            self::RUBLE => match($language) {
                'en' => 'rubles',
                'ru' => 'рублей',
                default => 'rubles',
            },
            self::EURO => match($language) {
                'en' => 'euros',
                'ru' => 'евро',
                default => 'euros',
            },
            self::POUND => match($language) {
                'en' => 'pounds',
                'ru' => 'фунтов',
                default => 'pounds',
            },
            self::YEN => match($language) {
                'en' => 'yen',
                'ru' => 'иен',
                default => 'yen',
            },
        };
    }
}

