<?php

namespace NetworkRailBusinessSystems\Entra\Tests\Unit\Helpers\Phone;

use NetworkRailBusinessSystems\Entra\Helpers\Phone;
use NetworkRailBusinessSystems\Entra\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ParseTest extends TestCase
{
    #[DataProvider('expectations')]
    public function test(?string $input, ?string $expected): void
    {
        $this->assertEquals(
            $expected,
            Phone::parse($input),
        );
    }

    public static function expectations(): array
    {
        return [
            'Null' => [
                'input' => null,
                'expected' => null,
            ],
            'Blank' => [
                'input' => '',
                'expected' => null,
            ],
            'Only symbols' => [
                'input' => '*',
                'expected' => null,
            ],
            'Only letters' => [
                'input' => 'tbc',
                'expected' => null,
            ],
            'Too short' => [
                'input' => '(123 45678)',
                'expected' => null,
            ],
            'Just right' => [
                'input' => '*01234567890',
                'expected' => '01234567890',
            ],
            'Too long' => [
                'input' => '+ 4412345678901',
                'expected' => null,
            ],
            'Area and bracketed prefix' => [
                'input' => '+44 (0)1234 567890',
                'expected' => '01234567890',
            ],
            'Area and spaced prefix' => [
                'input' => '+440123 456 7890',
                'expected' => '01234567890',
            ],
        ];
    }
}
