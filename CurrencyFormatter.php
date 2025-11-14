<?php

require_once 'NumberToWordsConverter.php';

class CurrencyFormatter
{
    private Currency $currency;
    private LanguageConfig $languageConfig;
    
    public function __construct(Currency $currency, LanguageConfig $languageConfig)
    {
        $this->currency = $currency;
        $this->languageConfig = $languageConfig;
    }
    
    /**
     * Convert a float number to currency string representation
     * 
     * @param float $amount The amount to convert (negative numbers will use absolute value)
     * @return string The formatted currency string
     */
    public function format(float $amount): string
    {
        // Use absolute value for negative numbers
        $absoluteAmount = abs($amount);
        
        // Work with cents to avoid floating point precision issues
        // Multiply by 100 first, then round to nearest integer
        $totalCents = (int) round($absoluteAmount * 100);
        
        // Split into dollars and cents
        $integerPart = (int) floor($totalCents / 100);
        $cents = $totalCents % 100;
        
        $language = $this->languageConfig->getLanguageCode();
        
        // Build the result string
        $parts = [];
        
        // Add currency part (convert to words)
        if ($integerPart > 0 || $cents === 0) {
            $integerWords = NumberToWordsConverter::convert($integerPart, $language);
            $currencyForm = PluralizationHelper::getCurrencyForm(
                $this->currency,
                $integerPart,
                $language
            );
            $parts[] = $integerWords . ' ' . $currencyForm;
        }
        
        // Add cents part (convert to words)
        // For Russian, kopecks use feminine gender
        if ($cents > 0) {
            $centsGender = ($language === 'ru') ? 'f' : 'm';
            $centsWords = NumberToWordsConverter::convert($cents, $language, $centsGender);
            $centForm = PluralizationHelper::getCentForm($cents, $this->languageConfig);
            $parts[] = $centsWords . ' ' . $centForm;
        }
        
        // If both parts are zero, return zero with currency
        if (empty($parts)) {
            $zeroWords = NumberToWordsConverter::convert(0, $language);
            $currencyForm = PluralizationHelper::getCurrencyForm(
                $this->currency,
                0,
                $language
            );
            return $zeroWords . ' ' . $currencyForm;
        }
        
        return implode(' ', $parts);
    }
}

