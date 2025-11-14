<?php

require_once 'Currency.php';
require_once 'LanguageConfig.php';
require_once 'PluralizationHelper.php';
require_once 'NumberToWordsConverter.php';
require_once 'CurrencyFormatter.php';

echo "=== English Examples ===\n";
$formatter = new CurrencyFormatter(Currency::DOLLAR, LanguageConfig::english());
echo $formatter->format(599.43234) . "\n"; // Output: five hundred ninety nine dollars forty four cents
echo $formatter->format(500.445) . "\n"; // Output: five hundred dollars forty five cents
echo $formatter->format(-122.33) . "\n"; // Output: one hundred twenty two dollars thirty three cents (uses abs)
echo $formatter->format(1.01) . "\n"; // Output: one dollar one cent

echo "\n=== Russian Examples ===\n";
$formatter = new CurrencyFormatter(Currency::RUBLE, LanguageConfig::russian());
echo $formatter->format(3321.321) . "\n"; // Output: три тысячи триста двадцать один рубль тридцать две копейки
echo $formatter->format(12220.5566) . "\n"; // Output: двенадцать тысяч двести двадцать рублей пятьдесят шесть копеек
echo $formatter->format(1.01) . "\n"; // Output: один рубль одна копейка
echo $formatter->format(2.02) . "\n"; // Output: два рубля две копейки
echo $formatter->format(5.05) . "\n"; // Output: пять рублей пять копеек
echo $formatter->format(100.50) . "\n"; // Output: сто рублей пятьдесят копеек

