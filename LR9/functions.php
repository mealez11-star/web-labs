<?php

// Кусочная функция из варианта 8.
function calculateFunction($x)
{
    if ($x <= 10) {
        return 7 * $x + 18;
    } elseif ($x < 20) {
        $denominator = 8 - $x * 0.5;
        if ($denominator == 0) {
            return 'error';
        }
        return ($x - 17) / $denominator;
    } else {
        return ($x + 4) * ($x - 7);
    }
}

// Три способа выполнить одну задачу. Результат каждого — массив строк.
function tabulate($start, $count, $step, $minimum, $maximum, $loop)
{
    $rows = [];
    $stopped = false;
    $i = 0;

    switch ($loop) {
        case 'while':
            while ($i < $count && !$stopped) {
                $x = $start + $i * $step;
                $value = calculateFunction($x);
                $rows[] = ['x' => $x, 'value' => $value];
                $stopped = $value !== 'error' && ($value < $minimum || $value >= $maximum);
                $i++;
            }
            break;

        case 'do':
            // При нулевом количестве значений цикл запускать не нужно.
            if ($count > 0) {
                do {
                    $x = $start + $i * $step;
                    $value = calculateFunction($x);
                    $rows[] = ['x' => $x, 'value' => $value];
                    $stopped = $value !== 'error' && ($value < $minimum || $value >= $maximum);
                    $i++;
                } while ($i < $count && !$stopped);
            }
            break;

        default:
            for ($i = 0; $i < $count; $i++) {
                $x = $start + $i * $step;
                $value = calculateFunction($x);
                $rows[] = ['x' => $x, 'value' => $value];
                if ($value !== 'error' && ($value < $minimum || $value >= $maximum)) {
                    $stopped = true;
                    break;
                }
            }
    }

    return ['rows' => $rows, 'stopped' => $stopped];
}

function formatNumber($value)
{
    // Округляется только конечный результат, без потери точности в расчётах.
    return number_format(round($value, 3), 3, '.', '');
}

function formatArgument($value)
{
    return rtrim(rtrim(formatNumber($value), '0'), '.');
}

function formatValue($value)
{
    if ($value === 'error') {
        return '<span class="error">error</span>';
    }
    return formatNumber($value);
}
