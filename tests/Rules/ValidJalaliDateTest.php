<?php

namespace Milwad\LaravelValidate\Tests\Rules;

use Milwad\LaravelValidate\Rules\ValidJalaliDate;
use Milwad\LaravelValidate\Tests\TestCase;

class ValidJalaliDateTest extends TestCase
{
    /**
     * Test jalali date is correct.
     */
    public function test_jalali_date_is_correct()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate]];
        $data = ['jalali_date' => '1384/8/25'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertTrue($passes);
    }

    /**
     * Test jalali date is not correct.
     */
    public function test_jalali_date_is_not_correct()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate]];
        $data = ['jalali_date' => '2016/15/25'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertFalse($passes);
    }

    /**
     * Test jalali date is not string.
     */
    public function test_jalali_date_is_not_string()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate]];
        $data = ['jalali_date' => ['2016/15/25']];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertFalse($passes);
    }

    /**
     * Test jalali date is correct with different default character.
     */
    public function test_jalali_date_is_correct_with_different_default_character()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate('-')]];
        $data = ['jalali_date' => '1384-8-25'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertTrue($passes);
    }

    /**
     * Test jalali date is not correct with different default character.
     */
    public function test_jalali_date_is_not_correct_with_different_default_character()
    {
        $rules = ['jalali_date' => [new ValidJalaliDate('-')]];
        $data = ['jalali_date' => '2016/15/25'];
        $passes = $this->app['validator']->make($data, $rules)->passes();

        $this->assertFalse($passes);
    }

    /**
     * Test the last day of Esfand exists only in leap years.
     */
    public function test_last_day_of_esfand_is_only_correct_in_leap_years()
    {
        $rule = new ValidJalaliDate;

        foreach ([1375, 1379, 1383, 1387, 1391, 1395, 1399, 1403, 1408, 1412] as $year) {
            $this->assertTrue($rule->passes('jalali_date', "$year/12/30"), "$year is a leap year");
        }

        foreach ([1396, 1397, 1398, 1400, 1401, 1402, 1404, 1405, 1406, 1407] as $year) {
            $this->assertTrue($rule->passes('jalali_date', "$year/12/29"));
            $this->assertFalse($rule->passes('jalali_date', "$year/12/30"), "$year is not a leap year");
        }
    }

    /**
     * Test the first six months have 31 days and the next five have 30.
     */
    public function test_last_day_of_other_months()
    {
        $rule = new ValidJalaliDate;

        $this->assertTrue($rule->passes('jalali_date', '1404/06/31'));
        $this->assertTrue($rule->passes('jalali_date', '1404/07/30'));
        $this->assertFalse($rule->passes('jalali_date', '1404/07/31'));
    }

    /**
     * Test text that is not a date fails without an exception.
     */
    public function test_jalali_date_is_not_a_date()
    {
        $rule = new ValidJalaliDate;

        foreach (['1404', '1404/1', '1404/1/2/3', 'a/b/c', '1404//1', '//', "1404/1/1\n"] as $value) {
            $this->assertFalse($rule->passes('jalali_date', $value), $value);
        }
    }
}
