
```markdown
# Money String Converter

A lightweight PHP library for converting numeric currency values into fully spelled-out, human-readable strings.  
Supports **multiple languages (English & Russian)**, **multiple currencies**, correct **pluralization**, and safe handling of floats.

---

## ⭐ Features

- Convert float numbers to currency strings  
  Example: `500.445` → `"five hundred dollars forty five cents"`
- Handles negative numbers using absolute value
- Avoids floating-point precision issues by converting to integer cents
- Supports multiple currencies:
  - Dollar (USD)
  - Ruble (RUB)
  - Euro (EUR)
  - Pound (GBP)
  - Yen (JPY)
- Proper pluralization rules for:
  - English
  - Russian (including gender for kopecks)
- Modular architecture:
  - `Currency` enum
  - `LanguageConfig`
  - `PluralizationHelper`
  - `NumberToWordsConverter`
  - `CurrencyFormatter`

---

## 📦 Installation

Just copy the repository files into your project and require them:

```

Currency.php
CurrencyFormatter.php
LanguageConfig.php
NumberToWordsConverter.php
PluralizationHelper.php

````

---

## 🚀 Usage

### English Examples

```php
require_once 'Currency.php';
require_once 'LanguageConfig.php';
require_once 'PluralizationHelper.php';
require_once 'NumberToWordsConverter.php';
require_once 'CurrencyFormatter.php';

$formatter = new CurrencyFormatter(Currency::DOLLAR, LanguageConfig::english());

echo $formatter->format(599.43234);
// five hundred ninety nine dollars forty four cents

echo $formatter->format(1.01);
// one dollar one cent
````

### Russian Examples

```php
$formatter = new CurrencyFormatter(Currency::RUBLE, LanguageConfig::russian());

echo $formatter->format(3321.321);
// три тысячи триста двадцать один рубль тридцать две копейки

echo $formatter->format(1.01);
// один рубль одна копейка
```

---

## 🏗 Architecture

### `Currency` enum

Stores all supported currencies and their singular/plural forms for each language.

### `LanguageConfig`

Defines language settings for:

* singular cent form
* plural cent form
* genitive plural cent form (Russian only)

### `NumberToWordsConverter`

Converts numbers into fully spelled-out words:

* English support
* Russian support with gender rules (masculine / feminine)

### `PluralizationHelper`

Handles all pluralization rules:

* English simple plural
* Russian 1 / 2–4 / 5–19 rule

### `CurrencyFormatter`

Main class that:

* converts the amount to cents
* splits into integer + cents
* converts each part to words
* applies currency plural rules

---

## 🧪 Example Output

```
=== English ===
five hundred dollars forty five cents
one hundred twenty two dollars thirty three cents

=== Russian ===
двенадцать тысяч двести двадцать рублей пятьдесят шесть копеек
два рубля две копейки
```

---

## 📄 License

MIT License — feel free to use in any commercial or private project.

````

---

# 📄 README_RU.md

```markdown
# Конвертер денег в текст

Небольшая PHP-библиотека, преобразующая числовые значения валюты в полностью прописанный текст.  
Поддерживает **русский и английский язык**, **правильные падежи**, **разные валюты**, и корректно работает с дробными числами.

---

## ⭐ Возможности

- Преобразование чисел с плавающей точкой в текстовый формат  
  Пример: `500.445` → `"пятьсот долларов сорок пять центов"`
- Автоматическая обработка отрицательных значений (через абсолютное значение)
- Работа с целыми копейками для исключения ошибок float
- Поддержка валют:
  - Доллар
  - Рубль
  - Евро
  - Фунт
  - Иена
- Корректные правила числительных:
  - английские
  - русские (1 / 2–4 / 5–19 + род для копеек)
- Архитектура из отдельных независимых модулей

---

## 📦 Установка

Просто подключите файлы в проекте:

````

Currency.php
CurrencyFormatter.php
LanguageConfig.php
NumberToWordsConverter.php
PluralizationHelper.php

````

---

## 🚀 Примеры использования

### Английский

```php
$formatter = new CurrencyFormatter(Currency::DOLLAR, LanguageConfig::english());

echo $formatter->format(599.43234);
// five hundred ninety nine dollars forty four cents
````
