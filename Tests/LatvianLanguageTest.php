<?php
namespace MauticPlugin\GranamLatvianVocativeBundle\Tests;

use MauticPlugin\GranamLatvianVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamLatvianVocativeBundle\LatvianLanguage;
use PHPUnit\Framework\TestCase;

class LatvianLanguageTest extends TestCase
{
    /**
     * @test
     * @dataProvider provideName
     */
    public function Name_is_converted(string $name, string $vocative, ?Gender $gender): void
    {
        $language = new LatvianLanguage();
        self::assertSame($vocative, $language->toVocative($name));
        self::assertSame($gender, $language->getGender($name));
    }

    /** @return array<array{string, string, Gender|null}> */
    public static function provideName(): array
    {
        return [
            ['Jānis', 'Jāni', Gender::Male],
            ['Toms Ozols', 'Tom Ozol', Gender::Male],
            ['Mikus', 'Miku', Gender::Male],
            ['Anna', 'Anna', Gender::Female],
            ['Māra Dejus', 'Māra Dejus', Gender::Female],
            ['JĀNIS BĒRZIŅŠ', 'JĀNI BĒRZIŅ', Gender::Male],
            ['Dārgais kolēģis', 'Dārgais kolēģi', Gender::Male],
            ['Cienījamā kundze', 'Cienījamā kundze', Gender::Female],
            ['Saša', 'Saša', null],
            ['Иван', 'Иван', null],
            'no letter, so the alias for an empty name is used' => ['123', '', null],
            ['-', '', null],
        ];
    }
}
