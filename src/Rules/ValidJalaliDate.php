<?php

namespace Milwad\LaravelValidate\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidJalaliDate implements Rule
{
    /**
     * Years where the 33-year cycle of leap years starts again.
     *
     * @see https://github.com/jalaali/jalaali-js
     *
     * @var int[]
     */
    private const CYCLE_BREAKS = [
        -61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210,
        1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178,
    ];

    public function __construct(
        public string $character = '/',
    ) {}

    /**
     * Check jalali date is valid.
     */
    public function passes($attribute, $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        $date = explode($this->character, $value);

        if (count($date) !== 3) {
            return false;
        }

        foreach ($date as $part) {
            if (! preg_match('/^-?\d{1,4}$/D', $part)) {
                return false;
            }
        }

        return $this->checkValidDate(...array_map('intval', $date));
    }

    /**
     * Get the validation error message.
     */
    public function message(): string
    {
        return __('validate.jalali_date');
    }

    /**
     * Checking whether the date is a Jalali date or not.
     */
    protected function checkValidDate(int $year, int $month, int $day): bool
    {
        return ($year >= -61 && $year <= 3177)
            && ($month >= 1 && $month <= 12)
            && $day >= 1 && $day <= $this->jalaliMonthLength($year, $month);
    }

    /**
     * Getting the number of days through the length of the month.
     */
    protected function jalaliMonthLength(int $year, int $month): int
    {
        if ($month <= 6) {
            return 31;
        }

        if ($month <= 11 || $this->isJalaliLeapYear($year)) {
            return 30;
        }

        return 29;
    }

    /**
     * Checking whether the Jalali year has 366 days.
     */
    protected function isJalaliLeapYear(int $year): bool
    {
        $start = self::CYCLE_BREAKS[0];

        foreach (self::CYCLE_BREAKS as $break) {
            if ($year < $break) {
                break;
            }

            $start = $break;
        }

        $length = $break - $start;
        $n = $year - $start;

        if ($length - $n < 6) {
            $n += intdiv($length + 4, 33) * 33 - $length;
        }

        return (($n + 1) % 33 - 1) % 4 === 0;
    }
}
