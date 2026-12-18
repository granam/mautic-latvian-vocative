<?php

declare(strict_types=1);

namespace MauticPlugin\GranamLatvianVocativeBundle\Library;

/**
 * Names of men and their family names take the vocative, Jānis Bērziņš → Jāni Bērziņ; names of women stay.
 * The rules follow deklinators, https://github.com/latvianapps/deklinators (MIT License).
 */
class LatvianName
{
    private const VOWELS_BUT_E = 'aāiīoōuūyáàâäãåíìîïóòôöõøúùûüýÿæœ';

    private const VOWELS = self::VOWELS_BUT_E . 'eēéèêë';

    /** After a vowel the ending is foreign, Thomas, Klaus or Tomás, and stays */
    private const NAME_ENDINGS = [
        '~(?<=[^' . self::VOWELS . '])is$~u' => 'i',
        '~(?<=[^' . self::VOWELS . '])us$~u' => 'u',
        '~(?<=[^' . self::VOWELS . '])[sš]$~u' => '',
    ];

    /** Common nouns keep the -s of the nominative, direktors, but for these */
    private const NOUN_ENDINGS = [
        '~(?<=[^' . self::VOWELS . '])is$~u' => 'i',
        '~(?<=ēj|āj|ej|aj|niek)s$~u' => '',
        '~(?<=iņ|in)š$~u' => '',
    ];

    private const MASCULINE_ENDING = '~(?:[^' . self::VOWELS . '](?:is|[sš])|o)$~u';

    /** Weaker than the other endings: Liepa is a family name of men too, Dejus one of women */
    private const WEAK_MASCULINE_ENDING = '~(?:[^' . self::VOWELS . ']u|[' . self::VOWELS_BUT_E . '])[sš]$~u';

    private const WEAK_FEMININE_ENDING = '~\p{L}[ae]$~u';

    /** Names whose ending does not tell their gender, all with the vocative equal to the nominative */
    private const NAMES = [
        'aļoša' => Gender::Masculine,
        'anrī' => Gender::Masculine,
        'andré' => Gender::Masculine,
        'cefanja' => Gender::Masculine,
        'dauka' => Gender::Masculine,
        'dave' => Gender::Masculine,
        'dima' => Gender::Masculine,
        'george' => Gender::Masculine,
        'iļja' => Gender::Masculine,
        'ilja' => Gender::Masculine,
        'janka' => Gender::Masculine,
        'ješka' => Gender::Masculine,
        'josé' => Gender::Masculine,
        'joshua' => Gender::Masculine,
        'jozua' => Gender::Masculine,
        'koļa' => Gender::Masculine,
        'kosta' => Gender::Masculine,
        'kostja' => Gender::Masculine,
        'luka' => Gender::Masculine,
        'mike' => Gender::Masculine,
        'miša' => Gender::Masculine,
        'ņikita' => Gender::Masculine,
        'nikita' => Gender::Masculine,
        'olivjē' => Gender::Masculine,
        'pierre' => Gender::Masculine,
        'steve' => Gender::Masculine,
        'vova' => Gender::Masculine,
        'goša' => Gender::Masculine,
        'griša' => Gender::Masculine,
        'ilya' => Gender::Masculine,
        'kolja' => Gender::Masculine,
        'kolya' => Gender::Masculine,
        'kostya' => Gender::Masculine,
        'misha' => Gender::Masculine,
        'petja' => Gender::Masculine,
        'toļa' => Gender::Masculine,
        'valera' => Gender::Masculine,
        'vaņa' => Gender::Masculine,
        'vanja' => Gender::Masculine,
        'vanya' => Gender::Masculine,
        'andre' => Gender::Masculine,
        'bruce' => Gender::Masculine,
        'jake' => Gender::Masculine,
        'jérôme' => Gender::Masculine,
        'jerome' => Gender::Masculine,
        'andrés' => Gender::Masculine,
        'moisés' => Gender::Masculine,
        'rené' => Gender::Masculine,
        'joe' => Gender::Masculine,
        'jose' => Gender::Masculine,
        'kyle' => Gender::Masculine,
        'rene' => Gender::Masculine,
        'wayne' => Gender::Masculine,
        'hans' => Gender::Masculine,
        'jens' => Gender::Masculine,
        'lars' => Gender::Masculine,
        'niels' => Gender::Masculine,
        'boris' => Gender::Masculine,
        'chris' => Gender::Masculine,
        'curtis' => Gender::Masculine,
        'denis' => Gender::Masculine,
        'dennis' => Gender::Masculine,
        'lewis' => Gender::Masculine,
        'morris' => Gender::Masculine,
        'otis' => Gender::Masculine,
        'travis' => Gender::Masculine,
        'agnes' => Gender::Feminine,
        'agnès' => Gender::Feminine,
        'inès' => Gender::Feminine,
        'inés' => Gender::Feminine,
        'dolores' => Gender::Feminine,
        'doris' => Gender::Feminine,
        'frances' => Gender::Feminine,
        'gladys' => Gender::Feminine,
        'ines' => Gender::Feminine,
        'iris' => Gender::Feminine,
        'lurdes' => Gender::Feminine,
        'mavis' => Gender::Feminine,
        'mercedes' => Gender::Feminine,
        'phyllis' => Gender::Feminine,
        'alexis' => null,
        'andrea' => null,
        'saša' => null,
        'sasha' => null,
        'charlie' => null,
        'jesse' => null,
        'lee' => null,
        'nicola' => null,
        'kris' => null,
        'luca' => null,
        'slava' => null,
        'zhenya' => null,
        'ženja' => null,
        'žeņa' => null,
    ];

    /** Family names of the sixth declension, of men and women, whose vocative is the nominative */
    private const UNCHANGED_FAMILY_NAMES = ['sirds'];

    /** Nouns of address with their vocative */
    private const WORDS_OF_ADDRESS = [
        'kungs' => ['kungs', Gender::Masculine],
        'kundze' => ['kundze', Gender::Feminine],
        'jaunkundze' => ['jaunkundze', Gender::Feminine],
        'biedrs' => ['biedri', Gender::Masculine],
        'tēvs' => ['tēv', Gender::Masculine],
        'cilvēks' => ['cilvēk', null],
        'draugs' => ['draugs', Gender::Masculine],
        'draudzene' => ['draudzene', Gender::Feminine],
        'klients' => ['klient', Gender::Masculine],
        'kliente' => ['kliente', Gender::Feminine],
        'kolēģis' => ['kolēģi', Gender::Masculine],
        'kolēģe' => ['kolēģe', Gender::Feminine],
        'lasītājs' => ['lasītāj', Gender::Masculine],
        'lasītāja' => ['lasītāja', Gender::Feminine],
        'partneris' => ['partneri', Gender::Masculine],
        'partnere' => ['partnere', Gender::Feminine],
    ];

    /** A family name before them is in the genitive, Bērziņa kungs */
    private const TITLES = ['kungs', 'kundze', 'jaunkundze'];

    private const UNCHANGED_WORDS = [
        'labdien' => null,
        'labrīt' => null,
        'labvakar' => null,
        'sveiki' => null,
        'sveiks' => Gender::Masculine,
        'sveika' => Gender::Feminine,
        'sveicināts' => Gender::Masculine,
        'sveicināta' => Gender::Feminine,
        'sveicināti' => null,
        'esi' => null,
        'esiet' => null,
        'čau' => null,
        'paldies' => null,
        'un' => null,
        'augsti' => null,
        'dāmas' => null,
        'kungi' => null,
        'cienījamie' => null,
        'dārgie' => null,
        'godātie' => null,
        'mīļie' => null,
    ];

    /** Definite adjectives, cienījamais or dārgā, stay in the vocative; their plural of women, godātās, too */
    private const DEFINITE_ADJECTIVE = '~\p{L}{3}(?:ais|ā|ās)$~u';

    /** Letters with a diacritic written as a letter and a combining mark */
    private const COMPOSED_LETTERS = [
        "a\u{0304}" => 'ā', "e\u{0304}" => 'ē', "i\u{0304}" => 'ī', "o\u{0304}" => 'ō', "u\u{0304}" => 'ū',
        "c\u{030C}" => 'č', "s\u{030C}" => 'š', "z\u{030C}" => 'ž',
        "g\u{0327}" => 'ģ', "k\u{0327}" => 'ķ', "l\u{0327}" => 'ļ', "n\u{0327}" => 'ņ', "r\u{0327}" => 'ŗ',
        "A\u{0304}" => 'Ā', "E\u{0304}" => 'Ē', "I\u{0304}" => 'Ī', "O\u{0304}" => 'Ō', "U\u{0304}" => 'Ū',
        "C\u{030C}" => 'Č', "S\u{030C}" => 'Š', "Z\u{030C}" => 'Ž',
        "G\u{0327}" => 'Ģ', "K\u{0327}" => 'Ķ', "L\u{0327}" => 'Ļ', "N\u{0327}" => 'Ņ', "R\u{0327}" => 'Ŗ',
    ];

    private const WORD = '~[\p{L}\p{M}]+~u';

    /** A combining mark left after composing is unknown; newer PCRE counts some of them as Latin */
    private const LATIN_WORD = '~^(?:\p{Latin}(?!\p{M}))+$~u';

    /**
     * @throws \InvalidArgumentException
     */
    public function vocative(string $name): string
    {
        $name = $this->normalize($name);
        if ($this->gender($name) === Gender::Feminine) {
            return $name;
        }
        \preg_match_all(self::WORD, $name, $matches, \PREG_OFFSET_CAPTURE);
        $vocative = '';
        $end = 0;
        foreach ($matches[0] as $index => [$word, $offset]) {
            $previousWord = $matches[0][$index - 1][0] ?? null;
            $next = $matches[0][$index + 1] ?? null;
            $isBeforeTitle = $next !== null
                && \in_array(\mb_strtolower($next[0]), self::TITLES, true)
                && \preg_match('~^\s+$~u', \substr($name, $offset + \strlen($word), $next[1] - $offset - \strlen($word))) === 1;
            $vocative .= \substr($name, $end, $offset - $end)
                . ($isBeforeTitle ? $word : $this->wordVocative($word, $previousWord));
            $end = $offset + \strlen($word);
        }

        return $vocative . \substr($name, $end);
    }

    /**
     * A title or an adjective tells the gender best, then the first name with a clear ending, then one with a weak one.
     *
     * @throws \InvalidArgumentException
     */
    public function gender(string $name): ?Gender
    {
        \preg_match_all(self::WORD, $this->normalize($name), $matches);
        $nameGender = null;
        $weakNameGender = null;
        $isOfBothGenders = false;
        foreach ($matches[0] as $word) {
            $key = \mb_strtolower($word);
            if (\array_key_exists($key, self::UNCHANGED_WORDS) || isset(self::WORDS_OF_ADDRESS[$key])) {
                $salutationGender = self::UNCHANGED_WORDS[$key] ?? self::WORDS_OF_ADDRESS[$key][1] ?? null;
                if ($salutationGender !== null) {
                    return $salutationGender;
                }
                continue;
            }
            if (\preg_match(self::DEFINITE_ADJECTIVE, $key) === 1) {
                $adjectiveGender = match (true) {
                    \str_ends_with($key, 'ais') => Gender::Masculine,
                    \str_ends_with($key, 'ā') => Gender::Feminine,
                    default => null,
                };
                if ($adjectiveGender !== null) {
                    return $adjectiveGender;
                }
                continue;
            }
            if ($nameGender !== null
                || \in_array($key, self::UNCHANGED_FAMILY_NAMES, true)
                || \preg_match(self::LATIN_WORD, $word) !== 1
            ) {
                continue;
            }
            if (\array_key_exists($key, self::NAMES)) {
                $nameGender = self::NAMES[$key];
                $isOfBothGenders = $isOfBothGenders || $nameGender === null;
            } elseif (\preg_match(self::MASCULINE_ENDING, $key) === 1) {
                $nameGender = Gender::Masculine;
            } elseif (\preg_match(self::WEAK_MASCULINE_ENDING, $key) === 1) {
                $weakNameGender ??= Gender::Masculine;
            } elseif (\preg_match(self::WEAK_FEMININE_ENDING, $key) === 1) {
                $weakNameGender ??= Gender::Feminine;
            }
        }

        return $nameGender ?? ($isOfBothGenders ? null : $weakNameGender);
    }

    /**
     * @throws \InvalidArgumentException
     */
    private function normalize(string $name): string
    {
        if (!\mb_check_encoding($name, 'UTF-8')) {
            throw new \InvalidArgumentException('The name is not valid UTF-8: ' . \bin2hex($name));
        }

        return \strtr($name, self::COMPOSED_LETTERS);
    }

    private function wordVocative(string $word, ?string $previousWord): string
    {
        $key = \mb_strtolower($word);
        if (\array_key_exists($key, self::UNCHANGED_WORDS)
            || \array_key_exists($key, self::NAMES)
            || \in_array($key, self::UNCHANGED_FAMILY_NAMES, true)
            || \preg_match(self::DEFINITE_ADJECTIVE, $key) === 1
            || \preg_match(self::LATIN_WORD, $word) !== 1
        ) {
            return $word;
        }
        if (isset(self::WORDS_OF_ADDRESS[$key])) {
            return $this->copyLetterCase($word, self::WORDS_OF_ADDRESS[$key][0]);
        }
        $isNounAfterAdjective = $previousWord !== null
            && $key === $word
            && \preg_match(self::DEFINITE_ADJECTIVE, \mb_strtolower($previousWord)) === 1;
        foreach ($isNounAfterAdjective ? self::NOUN_ENDINGS : self::NAME_ENDINGS as $ending => $vocativeEnding) {
            $vocative = \preg_replace($ending, $vocativeEnding, $key, 1, $count);
            if ($count === 1 && $vocative !== null) {
                return $this->copyLetterCase($word, $vocative);
            }
        }

        return $word;
    }

    /** JĀNIS → JĀNI, McDonalds keeps its capitals */
    private function copyLetterCase(string $original, string $lowerCaseReplacement): string
    {
        if (\mb_strtoupper($original) === $original) {
            return \mb_strtoupper($lowerCaseReplacement);
        }
        $commonLength = \min(\mb_strlen($original), \mb_strlen($lowerCaseReplacement));
        $result = '';
        for ($index = 0; $index < $commonLength; $index++) {
            $originalCharacter = \mb_substr($original, $index, 1);
            $replacementCharacter = \mb_substr($lowerCaseReplacement, $index, 1);
            $result .= \mb_strtolower($originalCharacter) === $replacementCharacter ? $originalCharacter : $replacementCharacter;
        }

        return $result . \mb_substr($lowerCaseReplacement, $commonLength);
    }
}
