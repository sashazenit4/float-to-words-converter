<?php

class PluralizationHelper
{
    /**
     * Get the correct plural form for Russian numbers
     */
    public static function getRussianPluralForm(int $number, string $singular, string $few, string $many): string
    {
        $mod10 = $number % 10;
        $mod100 = $number % 100;
        
        if ($mod100 >= 11 && $mod100 <= 19) {
            return $many;
        }
        
        if ($mod10 === 1) {
            return $singular;
        }
        
        if ($mod10 >= 2 && $mod10 <= 4) {
            return $few;
        }
        
        return $many;
    }
    
    /**
     * Get the correct plural form for English numbers
     */
    public static function getEnglishPluralForm(int $number, string $singular, string $plural): string
    {
        return $number === 1 ? $singular : $plural;
    }
    
    /**
     * Get currency form based on language and number
     */
    public static function getCurrencyForm(Currency $currency, int $number, string $language): string
    {
        if ($language === 'ru') {
            $singular = $currency->getSingularForm($language);
            $few = match($currency) {
                Currency::DOLLAR => 'доллара',
                Currency::RUBLE => 'рубля',
                Currency::EURO => 'евро',
                Currency::POUND => 'фунта',
                Currency::YEN => 'иены',
            };
            $many = $currency->getPluralForm($language);
            return self::getRussianPluralForm($number, $singular, $few, $many);
        }
        
        return self::getEnglishPluralForm(
            $number,
            $currency->getSingularForm($language),
            $currency->getPluralForm($language)
        );
    }
    
    /**
     * Get cent form based on language and number
     */
    public static function getCentForm(int $number, LanguageConfig $languageConfig): string
    {
        $language = $languageConfig->getLanguageCode();
        
        if ($language === 'ru') {
            return self::getRussianPluralForm(
                $number,
                $languageConfig->getCentSingular(),
                $languageConfig->getCentPlural(),
                $languageConfig->getCentGenitivePlural()
            );
        }
        
        return self::getEnglishPluralForm(
            $number,
            $languageConfig->getCentSingular(),
            $languageConfig->getCentPlural()
        );
    }
}

