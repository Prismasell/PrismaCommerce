<?php

namespace Modules\Settings\Tests\Unit;

use Modules\Settings\Support\SettingTypeValidator;
use Tests\TestCase;

class SettingTypeValidatorTest extends TestCase
{
    public function test_currency_type_validates_iso_codes(): void
    {
        $this->assertTrue(SettingTypeValidator::validate('currency', 'USD'));
        $this->assertTrue(SettingTypeValidator::validate('currency', 'eur'));
        $this->assertFalse(SettingTypeValidator::validate('currency', 'XYZ'));
        $this->assertFalse(SettingTypeValidator::validate('currency', 'US'));

        $this->assertSame('EUR', SettingTypeValidator::cast('currency', 'eur'));
    }

    public function test_integer_minor_unit_requires_non_negative_integer(): void
    {
        $this->assertTrue(SettingTypeValidator::validate('integer_minor_unit', 1999));
        $this->assertTrue(SettingTypeValidator::validate('integer_minor_unit', '0'));
        $this->assertFalse(SettingTypeValidator::validate('integer_minor_unit', -5));
        $this->assertFalse(SettingTypeValidator::validate('integer_minor_unit', 19.99));
        $this->assertFalse(SettingTypeValidator::validate('integer_minor_unit', 'free'));
    }

    public function test_scalar_types_validate_and_cast(): void
    {
        $this->assertTrue(SettingTypeValidator::validate('boolean', 'true'));
        $this->assertTrue(SettingTypeValidator::validate('integer', '42'));
        $this->assertFalse(SettingTypeValidator::validate('integer', 'forty'));

        $this->assertTrue(SettingTypeValidator::cast('boolean', '1'));
        $this->assertSame(42, SettingTypeValidator::cast('integer', '42'));
    }
}
