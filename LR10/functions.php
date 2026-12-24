<?php

function escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function split_text($text)
{
    return preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
}

function lower_text($text)
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($text, 'UTF-8');
    }

    // Русский и английский текст работает и без расширения mbstring.
    static $russian = null;
    if ($russian === null) {
        $upper = split_text('АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ');
        $lower = split_text('абвгдеёжзийклмнопрстуфхцчшщъыьэюя');
        $russian = array_combine($upper, $lower);
    }
    return strtolower(strtr($text, $russian));
}

function compare_words($first, $second)
{
    // В русском алфавите ё идёт после е, а не после я.
    static $positions = null;
    if ($positions === null) {
        $alphabet = '0123456789abcdefghijklmnopqrstuvwxyzабвгдеёжзийклмнопрстуфхцчшщъыьэюя';
        $positions = array_flip(split_text($alphabet));
    }

    $a = split_text((string) $first);
    $b = split_text((string) $second);
    for ($i = 0; $i < min(count($a), count($b)); $i++) {
        $left = $positions[$a[$i]] ?? 1000;
        $right = $positions[$b[$i]] ?? 1000;
        if ($left !== $right) {
            return $left <=> $right;
        }
        if ($a[$i] !== $b[$i]) {
            return strcmp($a[$i], $b[$i]);
        }
    }
    return count($a) <=> count($b);
}

function test_symbs($text)
{
    $symbols = [];
    foreach (split_text(lower_text($text)) as $symbol) {
        $symbols[$symbol] = ($symbols[$symbol] ?? 0) + 1;
    }
    return $symbols;
}

function test_it($text)
{
    $characters = split_text($text);
    $letters = 0;
    $lowercase = 0;
    $uppercase = 0;
    $punctuation = 0;
    $digits = 0;
    $word_count = 0;
    $word = '';
    $words = [];

    foreach ($characters as $character) {
        $is_letter = preg_match('/^\p{L}$/u', $character) === 1;
        $is_digit = preg_match('/^\p{Nd}$/u', $character) === 1;

        if ($is_letter) {
            $letters++;
            if (preg_match('/^\p{Ll}$/u', $character)) {
                $lowercase++;
            } elseif (preg_match('/^\p{Lu}$/u', $character)) {
                $uppercase++;
            }
        }
        if ($is_digit) {
            $digits++;
        }
        if (preg_match('/^\p{P}$/u', $character)) {
            $punctuation++;
        }

        if ($is_letter || $is_digit) {
            $word .= lower_text($character);
        } elseif ($word !== '') {
            $words[$word] = ($words[$word] ?? 0) + 1;
            $word_count++;
            $word = '';
        }
    }

    // Последнее слово нужно учесть и без пробела в конце текста.
    if ($word !== '') {
        $words[$word] = ($words[$word] ?? 0) + 1;
        $word_count++;
    }
    uksort($words, 'compare_words');

    return [
        'characters' => count($characters),
        'letters' => $letters,
        'lowercase' => $lowercase,
        'uppercase' => $uppercase,
        'punctuation' => $punctuation,
        'digits' => $digits,
        'word_count' => $word_count,
        'symbols' => test_symbs($text),
        'words' => $words
    ];
}

function symbol_name($symbol)
{
    switch ((string) $symbol) {
        case ' ': return 'Пробел';
        case "\n": return 'Перевод строки (\\n)';
        case "\r": return 'Возврат каретки (\\r)';
        case "\t": return 'Табуляция (\\t)';
        case "\u{00A0}": return 'Неразрывный пробел';
        case "\u{202F}": return 'Узкий неразрывный пробел';
        default: return (string) $symbol;
    }
}
