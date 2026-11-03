<?php

namespace Tests\Feature;

use App\Rules\IndonesianPhoneNumber;
use App\Rules\KelipatanSeribu;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class CustomValidationRulesTest extends TestCase
{
    /**
     * Test IndonesianPhoneNumber rule with valid Indonesian phone formats.
     */
    public function test_indonesian_phone_number_rule_accepts_valid_numbers(): void
    {
        $validNumbers = [
            '081234567890',
            '+6281234567890',
            '6281234567890',
            '0857-1234-5678',
            '0899 1234 5678',
            '(021) 7890123',
            '022-12345678',
        ];

        foreach ($validNumbers as $number) {
            $validator = Validator::make(
                ['phone' => $number],
                ['phone' => [new IndonesianPhoneNumber]]
            );

            $this->assertTrue($validator->passes(), "Expected '{$number}' to be considered a valid Indonesian phone number.");
        }
    }

    /**
     * Test IndonesianPhoneNumber rule rejects invalid numbers.
     */
    public function test_indonesian_phone_number_rule_rejects_invalid_numbers(): void
    {
        $invalidNumbers = [
            '12345',
            'not-a-number',
            '+14155552671', // US number
            '012345678',    // Starts with 01 (invalid Indonesian area/mobile)
            '08123',        // Too short
            '081234567890123456', // Too long
        ];

        foreach ($invalidNumbers as $number) {
            $validator = Validator::make(
                ['phone' => $number],
                ['phone' => [new IndonesianPhoneNumber]]
            );

            $this->assertTrue($validator->fails(), "Expected '{$number}' to be rejected as an invalid phone number.");
            $this->assertNotEmpty($validator->errors()->first('phone'));
        }
    }

    /**
     * Test KelipatanSeribu rule accepts positive multiples of 1,000.
     */
    public function test_kelipatan_seribu_rule_accepts_multiples_of_one_thousand(): void
    {
        $validValues = [1000, 2000, 15000, 50000, 100000, '25000'];

        foreach ($validValues as $val) {
            $validator = Validator::make(
                ['price' => $val],
                ['price' => [new KelipatanSeribu]]
            );

            $this->assertTrue($validator->passes(), "Expected '{$val}' to be valid multiple of 1000.");
        }
    }

    /**
     * Test KelipatanSeribu rule rejects non-multiples, zero, and negative values.
     */
    public function test_kelipatan_seribu_rule_rejects_non_multiples_or_negative(): void
    {
        $invalidValues = [0, -1000, 1500, 2550, 100, 999, 'abc', '1250'];

        foreach ($invalidValues as $val) {
            $validator = Validator::make(
                ['price' => $val],
                ['price' => [new KelipatanSeribu]]
            );

            $this->assertTrue($validator->fails(), "Expected '{$val}' to be rejected by KelipatanSeribu rule.");
            $this->assertNotEmpty($validator->errors()->first('price'));
        }
    }
}
