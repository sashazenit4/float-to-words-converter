<?php

class NumberToWordsConverter
{
    /**
     * Convert a number to words in the specified language
     * @param int $number The number to convert
     * @param string $language Language code ('en' or 'ru')
     * @param string $gender Gender for Russian: 'm' (masculine, default) or 'f' (feminine)
     */
    public static function convert(int $number, string $language, string $gender = 'm'): string
    {
        if ($number === 0) {
            return match($language) {
                'en' => 'zero',
                'ru' => 'ноль',
                default => 'zero',
            };
        }
        
        return match($language) {
            'en' => self::convertToEnglish($number),
            'ru' => self::convertToRussian($number, $gender),
            default => self::convertToEnglish($number),
        };
    }
    
    /**
     * Convert number to English words
     */
    private static function convertToEnglish(int $number): string
    {
        if ($number === 0) {
            return 'zero';
        }
        
        if ($number < 0) {
            return 'negative ' . self::convertToEnglish(abs($number));
        }
        
        $words = [];
        
        // Handle thousands
        if ($number >= 1000) {
            $thousands = (int) floor($number / 1000);
            $words[] = self::convertToEnglish($thousands) . ' thousand';
            $number %= 1000;
        }
        
        // Handle hundreds
        if ($number >= 100) {
            $hundreds = (int) floor($number / 100);
            $words[] = self::convertUnits($hundreds) . ' hundred';
            $number %= 100;
        }
        
        // Handle tens and units
        if ($number > 0) {
            if ($number < 20) {
                $words[] = self::convertUnits($number);
            } else {
                $tens = (int) floor($number / 10);
                $units = $number % 10;
                $words[] = self::convertTens($tens);
                if ($units > 0) {
                    $words[] = self::convertUnits($units);
                }
            }
        }
        
        return implode(' ', $words);
    }
    
    /**
     * Convert number to Russian words
     * @param string $gender 'm' for masculine (default), 'f' for feminine
     */
    private static function convertToRussian(int $number, string $gender = 'm'): string
    {
        if ($number === 0) {
            return 'ноль';
        }
        
        if ($number < 0) {
            return 'минус ' . self::convertToRussian(abs($number), $gender);
        }
        
        $words = [];
        
        // Handle thousands (always masculine)
        if ($number >= 1000) {
            $thousands = (int) floor($number / 1000);
            $thousandsWord = self::convertToRussianThousands($thousands);
            $words[] = $thousandsWord;
            $number %= 1000;
        }
        
        // Handle hundreds (always masculine)
        if ($number >= 100) {
            $hundreds = (int) floor($number / 100);
            $words[] = self::convertRussianHundreds($hundreds);
            $number %= 100;
        }
        
        // Handle tens and units (last part respects gender)
        if ($number > 0) {
            if ($number < 20) {
                $words[] = self::convertRussianUnits($number, $gender);
            } else {
                $tens = (int) floor($number / 10);
                $units = $number % 10;
                $words[] = self::convertRussianTens($tens);
                if ($units > 0) {
                    $words[] = self::convertRussianUnits($units, $gender);
                }
            }
        }
        
        return implode(' ', $words);
    }
    
    /**
     * Convert units (1-9) to English
     */
    private static function convertUnits(int $number): string
    {
        return match($number) {
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
            6 => 'six',
            7 => 'seven',
            8 => 'eight',
            9 => 'nine',
            10 => 'ten',
            11 => 'eleven',
            12 => 'twelve',
            13 => 'thirteen',
            14 => 'fourteen',
            15 => 'fifteen',
            16 => 'sixteen',
            17 => 'seventeen',
            18 => 'eighteen',
            19 => 'nineteen',
            default => '',
        };
    }
    
    /**
     * Convert tens (20, 30, 40, etc.) to English
     */
    private static function convertTens(int $tens): string
    {
        return match($tens) {
            2 => 'twenty',
            3 => 'thirty',
            4 => 'forty',
            5 => 'fifty',
            6 => 'sixty',
            7 => 'seventy',
            8 => 'eighty',
            9 => 'ninety',
            default => '',
        };
    }
    
    /**
     * Convert units (1-9) to Russian
     * @param string $gender 'm' for masculine (default), 'f' for feminine
     */
    private static function convertRussianUnits(int $number, string $gender = 'm'): string
    {
        // For numbers 1 and 2, gender matters
        if ($number === 1) {
            return $gender === 'f' ? 'одна' : 'один';
        }
        if ($number === 2) {
            return $gender === 'f' ? 'две' : 'два';
        }
        
        // For other numbers, gender doesn't matter
        return match($number) {
            3 => 'три',
            4 => 'четыре',
            5 => 'пять',
            6 => 'шесть',
            7 => 'семь',
            8 => 'восемь',
            9 => 'девять',
            10 => 'десять',
            11 => 'одиннадцать',
            12 => 'двенадцать',
            13 => 'тринадцать',
            14 => 'четырнадцать',
            15 => 'пятнадцать',
            16 => 'шестнадцать',
            17 => 'семнадцать',
            18 => 'восемнадцать',
            19 => 'девятнадцать',
            default => '',
        };
    }
    
    /**
     * Convert tens (20, 30, 40, etc.) to Russian
     */
    private static function convertRussianTens(int $tens): string
    {
        return match($tens) {
            2 => 'двадцать',
            3 => 'тридцать',
            4 => 'сорок',
            5 => 'пятьдесят',
            6 => 'шестьдесят',
            7 => 'семьдесят',
            8 => 'восемьдесят',
            9 => 'девяносто',
            default => '',
        };
    }
    
    /**
     * Convert hundreds (100, 200, 300, etc.) to Russian
     */
    private static function convertRussianHundreds(int $hundreds): string
    {
        return match($hundreds) {
            1 => 'сто',
            2 => 'двести',
            3 => 'триста',
            4 => 'четыреста',
            5 => 'пятьсот',
            6 => 'шестьсот',
            7 => 'семьсот',
            8 => 'восемьсот',
            9 => 'девятьсот',
            default => '',
        };
    }
    
    /**
     * Convert thousands with proper pluralization
     */
    private static function convertToRussianThousands(int $number): string
    {
        $thousandsBase = self::convertToRussian($number);
        
        // Determine the form of "тысяча"
        $mod10 = $number % 10;
        $mod100 = $number % 100;
        
        $thousandForm = 'тысяч';
        if ($mod100 >= 11 && $mod100 <= 19) {
            $thousandForm = 'тысяч';
        } elseif ($mod10 === 1) {
            $thousandForm = 'тысяча';
        } elseif ($mod10 >= 2 && $mod10 <= 4) {
            $thousandForm = 'тысячи';
        }
        
        return $thousandsBase . ' ' . $thousandForm;
    }
}

