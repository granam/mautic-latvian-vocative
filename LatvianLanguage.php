<?php
namespace MauticPlugin\GranamLatvianVocativeBundle;

use MauticPlugin\GranamLatvianVocativeBundle\Core\Language\Gender;
use MauticPlugin\GranamLatvianVocativeBundle\Core\Language\Language;
use MauticPlugin\GranamLatvianVocativeBundle\Library\Gender as LatvianGender;
use MauticPlugin\GranamLatvianVocativeBundle\Library\LatvianName;

class LatvianLanguage implements Language
{
    private readonly LatvianName $latvianName;

    public function __construct()
    {
        $this->latvianName = new LatvianName();
    }

    public function toVocative(string $name): string
    {
        return \preg_match('~\p{L}~u', $name) === 1 ? $this->latvianName->vocative($name) : '';
    }

    public function getGender(string $name): ?Gender
    {
        return match ($this->latvianName->gender($name)) {
            LatvianGender::Masculine => Gender::Male,
            LatvianGender::Feminine => Gender::Female,
            null => null,
        };
    }
}
