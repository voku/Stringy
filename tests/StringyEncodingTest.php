<?php

require_once __DIR__ . '/../src/Stringy.php';

use Stringy\Stringy as S;

/**
 * A string in another encoding than UTF-8 gives the same result as the same string in UTF-8, and the result keeps the
 * encoding, so that the next call works, too.
 *
 * @internal
 */
final class StringyEncodingTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @return array<string, array{0: string, 1: string, 2: array<int, mixed>, 3: bool|string|string[], 4?: string[]}>
     */
    public static function methodProvider(): array
    {
        return [
            // method => string, method, arguments, expected (all of them are converted to the encoding), encodings
            'after'                    => ['äöüöß', 'after', ['ö'], 'ü ß'],
            'afterFirst'               => ['äöüäöü', 'afterFirst', ['ö'], 'üäöü'],
            'afterFirstIgnoreCase'     => ['äöüäöü', 'afterFirstIgnoreCase', ['Ö'], 'üäöü'],
            'afterLast'                => ['äöüäöé', 'afterLast', ['ö'], 'é'],
            'afterLastIgnoreCase'      => ['äöüäöé', 'afterLastIgnoreCase', ['Ö'], 'é'],
            'at'                       => ['äöü', 'at', [1], 'ö'],
            'at, from the end'         => ['äöü', 'at', [-1], 'ü'],
            'before'                   => ['äöü', 'before', ['ö'], 'ä'],
            'beforeFirst'              => ['äöüäöü', 'beforeFirst', ['ö'], 'ä'],
            'beforeFirstIgnoreCase'    => ['äöüäöü', 'beforeFirstIgnoreCase', ['Ö'], 'ä'],
            'beforeLast'               => ['äöüäöü', 'beforeLast', ['ö'], 'äöüä'],
            'beforeLastIgnoreCase'     => ['äöüäöü', 'beforeLastIgnoreCase', ['Ö'], 'äöüä'],
            'capitalizePersonalName'   => ['jörg  von örtel', 'capitalizePersonalName', [], 'Jörg von Örtel'],
            'chars'                    => ['Öl é', 'chars', [], ['Ö', 'l', ' ', 'é']],
            'chunk'                    => ['Öl für', 'chunk', [2], ['Öl', ' f', 'ür']],
            'collapseWhitespace'       => ['  Öl  für é ', 'collapseWhitespace', [], 'Öl für é'],
            'dasherize'                => ['ÖlÜber äpfel', 'dasherize', [], 'öl-über-äpfel'],
            'delimit'                  => ['ÖlÜber äpfel', 'delimit', ['ß'], 'ölßüberßäpfel'],
            'extractSpecialCharacters' => ['Öl-über, é?', 'extractSpecialCharacters', [], '-,?'],
            'first'                    => ['äöü', 'first', [2], 'äö'],
            'hasLowerCase'             => ['ÄÖü', 'hasLowerCase', [], true],
            'hasUpperCase'             => ['äöÜ', 'hasUpperCase', [], true],
            'hexDecode'                => ['ö\xe4', 'hexDecode', [], 'öä'],
            'hexEncode'                => ['ö€', 'hexEncode', [], 'U+00f6U+20ac', ['UTF-8', 'ISO-8859-15', 'WINDOWS-1252', 'UTF-16BE']],
            'humanize'                 => ['über_äpfel_id', 'humanize', [], 'Über äpfel'],
            'is'                       => ['Größe (ü) \\', 'is', ['Gr*(ü) \\'], true],
            'is, wildcard at the end'  => ['Größe', 'is', ['Grö*'], true],
            'is, not'                  => ['Größe', 'is', ['*rö'], false],
            'isAlpha'                  => ['äÖß', 'isAlpha', [], true],
            'isAlphanumeric'           => ['äÖ1', 'isAlphanumeric', [], true],
            'isBlank'                  => ["\u{A0}", 'isBlank', [], true],
            'isHtml'                   => ['<b>ä</b>', 'isHtml', [], true],
            'isLowerCase'              => ['äöß', 'isLowerCase', [], true],
            'isPrintable'              => ['äö', 'isPrintable', [], true],
            'isPunctuation'            => ['¿?', 'isPunctuation', [], true],
            'isUpperCase'              => ['ÄÖ', 'isUpperCase', [], true],
            'isWhitespace'             => ["\u{A0}", 'isWhitespace', [], true],
            'kebabCase'                => ['Öl über Äpfel', 'kebabCase', [], 'öl-über-äpfel'],
            'lines'                    => ["Öl\nfür", 'lines', [], ['Öl', 'für']],
            'lineWrap'                 => ['Ölfür é', 'lineWrap', [3, 'ß', false], 'Ölfßürßé'],
            'lineWrapAfterWord'        => ['Öl für é', 'lineWrapAfterWord', [4, 'ß', false], 'Ölßfürßé'],
            'pad'                      => ['äö', 'pad', [5, 'éß', 'left'], 'éßéäö'],
            'padBoth'                  => ['äö', 'padBoth', [4, 'é'], 'éäöé'],
            'padLeft'                  => ['äö', 'padLeft', [4, 'é'], 'ééäö'],
            'padRight'                 => ['äö', 'padRight', [4, 'é'], 'äöéé'],
            'pascalCase'               => ['öl über äpfel', 'pascalCase', [], 'ÖlÜberÄpfel'],
            'regexReplace'             => ['Öl über', 'regexReplace', ['(ü)b', '\1é'], 'Öl üéer'],
            'replace, ignoring case'    => ['Öl über', 'replace', ['Ü', 'é', false], 'Öl éber'],
            'replaceAll, ignoring case' => ['Öl über', 'replaceAll', [['Ü', 'ö'], 'é', false], 'él éber'],
            'reverse'                  => ['äöüß', 'reverse', [], 'ßüöä'],
            'shortenAfterWord'         => ['Öl über Äpfel', 'shortenAfterWord', [9, 'é'], 'Öl überé'],
            'slugify'                  => ['Öl für Straße', 'slugify', [], 'ol-fur-strasse'],
            'slugify, replacements'    => ['Öl für é', 'slugify', ['-', 'en', ['ü' => 'ß', 'é' => 'ö']], 'ol-fssr-o'],
            'slugify, separator'       => ['Öl für é', 'slugify', ['·'], 'ol·fur·e'],
            'snakeCase'                => ['Öl über Äpfel', 'snakeCase', [], 'öl_über_äpfel'],
            'split'                    => ['Ölßfürßé', 'split', ['ß'], ['Öl', 'für', 'é']],
            'split, limit'             => ['Ölßfürßé', 'split', ['ß', 2], ['Öl', 'für']],
            'stripeCssMediaQueries'    => ['ä @media screen { .ö { color: red } }ü', 'stripeCssMediaQueries', [], 'ä ü'],
            'stripeEmptyHtmlTags'      => ['<p>ä</p><b></b>ö', 'stripeEmptyHtmlTags', [], '<p>ä</p>ö'],
            'stripWhitespace'          => [' Öl  für é ', 'stripWhitespace', [], 'Ölfüré'],
            'studlyCase'               => ['öl über äpfel', 'studlyCase', [], 'ÖlÜberÄpfel'],
            'surround'                 => ['äöü', 'surround', ['é'], 'éäöüé'],
            'toAscii'                  => ['Öl für Straße', 'toAscii', [], 'Ol fur Strasse'],
            'toLowerCase, same length' => ['KÖLN', 'toLowerCase', [true], 'köln'],
            'toTransliterate'          => ['Öl für Straße', 'toTransliterate', [], 'Ol fur Strasse'],
            'toTransliterate, unknown' => ["\u{E000}l", 'toTransliterate', [false, 'ß'], 'ßl', ['UTF-8', 'UTF-16BE']],
            'toUpperCase, same length' => ['user@köln', 'toUpperCase', [true], 'USER@KÖLN'],
            'trim'                     => [' Öl é ', 'trim', [], 'Öl é'],
            'trim, chars'              => ['äöÖl éöä', 'trim', ['äö'], 'Öl é'],
            'trimLeft'                 => [' Öl é ', 'trimLeft', [], 'Öl é '],
            'trimRight'                => [' Öl é ', 'trimRight', [], ' Öl é'],
            'underscored'              => ['ÖlÜber äpfel', 'underscored', [], 'öl_über_äpfel'],
            'urlify'                   => ['Öl für Straße', 'urlify', [], 'ol-fur-strasse'],
            'urlify, separator'        => ['Öl für é', 'urlify', ['·'], 'ol·fur·e'],
            'urlify, replacements'     => ['Öl für é', 'urlify', ['-', 'en', ['ü' => 'ß', 'é' => 'ö']], 'ol-fssr-o'],
            'words'                    => ['Öl für-é', 'words', [], ['', 'Öl', ' ', 'für-é', '']],
        ];
    }

    /**
     * The result in another encoding is the result in UTF-8, converted.
     *
     * @dataProvider methodProvider
     *
     * @param array<int, mixed>    $arguments
     * @param bool|string|string[] $expected
     * @param string[]             $encodings
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('methodProvider')]
    public function testSameResultAsWithUtf8(string $str, string $method, array $arguments, $expected, array $encodings = ['UTF-8', 'ISO-8859-1', 'UTF-16BE'])
    {
        foreach ($encodings as $encoding) {
            $argumentsInEncoding = [];
            foreach ($arguments as $argument) {
                if (\is_array($argument)) {
                    $argumentsInEncoding[] = \array_combine(
                        self::convert(\array_keys($argument), $encoding, 'UTF-8'),
                        self::convert(\array_values($argument), $encoding, 'UTF-8')
                    );
                } else {
                    $argumentsInEncoding[] = \is_string($argument) && !\in_array($argument, ['left', 'en'], true)
                        ? \mb_convert_encoding($argument, $encoding, 'UTF-8')
                        : $argument;
                }
            }

            $result = S::create(\mb_convert_encoding($str, $encoding, 'UTF-8'), $encoding)->{$method}(...$argumentsInEncoding);

            if (\is_bool($expected)) {
                static::assertSame($expected, $result, $encoding);

                continue;
            }

            $strings = [];
            foreach (\is_array($result) ? $result : [$result] as $item) {
                if ($method !== 'chars') { // the only one that gives strings
                    static::assertInstanceOf(S::class, $item);
                    static::assertSame($encoding, $item->getEncoding());
                }
                $strings[] = (string) $item;
            }

            static::assertSame((array) $expected, self::convert($strings, 'UTF-8', $encoding), $encoding);
        }
    }

    /**
     * The line break and the other defaults are one byte, also for encodings with more bytes for each character.
     */
    public function testDefaultArguments()
    {
        foreach (['UTF-8', 'ISO-8859-1', 'UTF-16BE', 'UTF-16LE', 'UTF-32LE'] as $encoding) {
            $stringy = S::create(\mb_convert_encoding('Öl für', $encoding, 'UTF-8'), $encoding);

            foreach (['hardWrap' => "Öl\nfür", 'softWrap' => "Öl\nfür", 'lineWrap' => "Öl\nfür\n", 'lineWrapAfterWord' => "Öl\nfür\n"] as $method => $expected) {
                static::assertSame([$expected], self::convert([$stringy->{$method}(3)->toString()], 'UTF-8', $encoding), $method . ' ' . $encoding);
            }
        }

        // "?" for a character without a transliteration
        $unknown = "\xE0\x00\x00l";
        static::assertSame("\x00?\x00l", S::create($unknown, 'UTF-16BE')->toTransliterate()->toString());
    }

    /**
     * "表示" in SJIS: the second byte of "表" is the one of a backslash.
     */
    public function testBytesThatLookLikeAscii()
    {
        $stringy = S::create("\x95\x5C\x8E\xA6", 'SJIS');

        static::assertTrue($stringy->is("\x95\x5C*"));
        static::assertFalse($stringy->is("\x93\xFA*"));
        // the second byte of "テ" is "e"
        static::assertSame('tesuto', S::create("\x83\x65\x83\x58\x83\x67", 'SJIS')->urlify('-', 'en', ['e' => 'x'])->toString());
        // the second byte of "Б" is "A"
        static::assertSame('bv', S::create("\x84\x41\x84\x42", 'SJIS')->slugify('-', 'en', ['A' => 'x'])->toString());
    }

    /**
     * Only iconv knows this encoding.
     */
    public function testWindows1250()
    {
        $stringy = S::create("\x8Elu\x9D", 'WINDOWS-1250');

        static::assertSame('Zlut', $stringy->toAscii()->toString());
        static::assertSame('zlut', $stringy->slugify()->toString());
        static::assertSame("Zlut\x9Ax", S::create("\x8Elu\x9D x", 'WINDOWS-1250')->slugify("\x9A", 'en', [], true, false)->toString());
    }

    /**
     * A string that is not valid keeps its bytes.
     */
    public function testChunkKeepsInvalidBytes()
    {
        static::assertSame(["a\xE4", 'b'], \array_map('strval', S::create("a\xE4b")->chunk(2)));
    }

    /**
     * A subclass can have static methods with these names: before PHP 8, it is a fatal error if Stringy has a private
     * method with the same name that is not static. So the methods of Stringy have longer names.
     */
    public function testSubclassWithStaticFromUtf8()
    {
        $stringy = new class("\xD6l", 'ISO-8859-1') extends S {
            public static function fromUtf8(string $str): string
            {
                return $str;
            }

            public static function toUtf8(string $str): string
            {
                return $str;
            }
        };

        static::assertSame('ol', $stringy->slugify()->toString());
    }

    /**
     * A string that is not ASCII, but marked as such, is read as UTF-8, and "&lt;" does not become "<".
     */
    public function testAsciiAndHtmlEntities()
    {
        static::assertSame('Ol', S::create('Öl', 'ASCII')->toAscii()->toString());
        static::assertTrue(S::create("f\xF6o", 'ASCII')->isPrintable());

        foreach (['HTML-ENTITIES', 'html'] as $encoding) {
            foreach (['toAscii', 'toTransliterate', 'utf8ify'] as $method) {
                static::assertSame('&lt;b&gt;', S::create('&lt;b&gt;', $encoding)->{$method}()->toString(), $method);
            }
            static::assertSame('&lt; -b', S::create('&lt; B', $encoding)->kebabCase()->toString());
            static::assertSame('&lt;B&gt;', S::create('&lt;b&gt;', $encoding)->toTitleCase()->toString());
            static::assertSame('&lt;B&gt;', S::create('&lt;b&gt;', $encoding)->toUpperCase()->toString());
            static::assertSame('&lt;b&gt;', S::create('&lt;B&gt;', $encoding)->toLowerCase()->toString());
            static::assertSame('Don&#39;t', S::create('don&#039;t', $encoding)->toTitleCase()->toString());
            static::assertTrue(S::create('Tom &amp; Jerry', $encoding)->isPrintable());
            static::assertTrue(S::create('f&#246;o b', $encoding)->is('f&#246;o*'));
            foreach (['substringOf', 'substringOfIgnoreCase', 'lastSubstringOf', 'lastSubstringOfIgnoreCase'] as $method) {
                static::assertSame('&lt;b&gt; ', S::create('&lt;b&gt; x', $encoding)->{$method}('x', true)->toString(), $method);
            }
        }
    }

    /**
     * The same letters with and without $tryToKeepStringLength.
     */
    public function testTurkishRules()
    {
        foreach ([false, true] as $tryToKeepStringLength) {
            static::assertSame("\xDDZM\xDDR", S::create('izmir', 'ISO-8859-9')->toUpperCase($tryToKeepStringLength)->toString());
            static::assertSame("d\xFDi", S::create("DI\xDD", 'ISO-8859-9')->toLowerCase($tryToKeepStringLength)->toString());
        }
    }

    /**
     * "\xAE" and "\xA5" are no characters in ISO-8859-3, but they are not the same.
     */
    public function testReplaceOfBytesThatTheEncodingDoesNotDefine()
    {
        static::assertSame("a\xAEb", S::create("a\xAEb", 'ISO-8859-3')->replace("\xA5", 'x', false)->toString());
        static::assertSame('axb', S::create("a\xAEb", 'ISO-8859-3')->replace("\xAE", 'x', false)->toString());
    }

    /**
     * The opposite of the results above.
     */
    public function testIsAndHasMethodsAreFalse()
    {
        foreach (['isAlpha' => "\xE41", 'isAlphanumeric' => "\xE4-", 'isBlank' => "\xE4", 'isHtml' => "\xE4", 'isLowerCase' => "\xC4", 'isPrintable' => "\xE4\xAD", 'isPunctuation' => "\xE4", 'isUpperCase' => "\xE4", 'hasLowerCase' => "\xC4", 'hasUpperCase' => "\xE4"] as $method => $str) {
            static::assertFalse(S::create($str, 'ISO-8859-1')->{$method}(), $method);
        }
    }

    /**
     * The result is always UTF-8, and is marked as such.
     */
    public function testUtf8ify()
    {
        $result = S::create("Gr\xF6\xDFe", 'ISO-8859-1')->utf8ify();

        static::assertSame('Größe', $result->toString());
        static::assertSame('UTF-8', $result->getEncoding());
    }

    /**
     * These bytes are valid UTF-8, too: "\xE4\xA0\xA0" is U+4820, but in ISO-8859-1 "ä" and two non-breaking spaces.
     */
    public function testCharactersThatLookLikeUtf8()
    {
        $stringy = S::create("\xA0\xE4\xA0\xA0b\xA0", 'ISO-8859-1');

        static::assertSame(["\xA0", "\xE4", "\xA0", "\xA0", 'b', "\xA0"], $stringy->chars());
        static::assertSame("\xE4\xA0\xA0b", $stringy->trim()->toString());
        static::assertSame("\xE4 b", $stringy->collapseWhitespace()->toString());
        static::assertSame('U+00a0U+00e4U+00a0U+00a0U+0062U+00a0', $stringy->hexEncode()->toString());

        // "\xDF\xAB" is U+07EB
        $stringy = S::create("\xBBSpa\xDF\xAB", 'ISO-8859-1');

        static::assertSame('spass', $stringy->slugify()->toString());
        static::assertSame('spass', $stringy->urlify()->toString());
        static::assertSame('>>Spass<<', $stringy->toAscii()->toString());
        static::assertSame('>>Spass<<', $stringy->toTransliterate()->toString());
        static::assertSame("\xBB\xAB", $stringy->extractSpecialCharacters()->toString());
        static::assertSame('»Spaß«', $stringy->utf8ify()->toString());
    }

    /**
     * $stringy[1] is a character of the encoding.
     */
    public function testOffsetGetInTheEncoding()
    {
        $stringy = S::create("\xE4\xF6\xFC", 'ISO-8859-1');

        static::assertSame("\xF6", $stringy[1]);
        static::assertSame("\xE4", $stringy[-3]);
    }

    /**
     * The length is the number of characters, not of bytes.
     */
    public function testOffsetGetThrowsForTheLengthInTheEncoding()
    {
        $this->expectException(\OutOfBoundsException::class);

        S::create("\x00\xE4\x00\xF6", 'UTF-16BE')->offsetGet(2);
    }

    /**
     * The characters are taken in the encoding of the string.
     */
    public function testShuffleAndRandomStringInTheEncoding()
    {
        $chars = "\xE4\xF6\xFC\xDF";

        $shuffled = S::create($chars, 'ISO-8859-1')->shuffle();
        static::assertSame('ISO-8859-1', $shuffled->getEncoding());
        static::assertSame(\count_chars($chars, 1), \count_chars($shuffled->toString(), 1));

        $random = S::create('', 'ISO-8859-1')->appendRandomString(50, $chars);
        static::assertSame('ISO-8859-1', $random->getEncoding());
        static::assertSame(50, \strspn($random->toString(), $chars));
    }

    /**
     * Characters that are no UTF-8 stay as they are.
     */
    public function testReplaceFirstAndLastKeepTheOtherCharacters()
    {
        $stringy = S::create("\xFCber D\xF6sseld\xF6rf", 'ISO-8859-1');

        static::assertSame("\xFCber D\xFCsseld\xF6rf", $stringy->replaceFirst("\xF6", "\xFC")->toString());
        static::assertSame("\xFCber D\xF6sseld\xFCrf", $stringy->replaceLast("\xF6", "\xFC")->toString());
    }

    /**
     * The results are not marked as UTF-8 if they are not.
     */
    public function testUrlMethodsAndWordsKeepTheEncoding()
    {
        foreach (['urlDecode', 'urlDecodeRaw', 'urlEncode', 'urlEncodeRaw'] as $method) {
            static::assertSame('ISO-8859-1', S::create('foo bar', 'ISO-8859-1')->{$method}()->getEncoding(), $method);
        }

        // these two convert everything to UTF-8
        foreach (['urlDecodeMulti', 'urlDecodeRawMulti'] as $method) {
            $result = S::create('D%FCsseldorf', 'ISO-8859-1')->{$method}();
            static::assertSame('Düsseldorf', $result->toString(), $method);
            static::assertSame('UTF-8', $result->getEncoding(), $method);
        }

        $words = S::create('foo bar', 'ISO-8859-1')->words('', true);
        static::assertSame(['foo', 'bar'], \array_map('strval', $words));
        static::assertSame('ISO-8859-1', $words[0]->getEncoding());
    }

    /**
     * A line break is a character like every other.
     */
    public function testNthCountsLineBreaks()
    {
        static::assertSame("a\nc", S::create("ab\ndce")->nth(2)->toString());
        static::assertSame("\nf", S::create("ab\ndéf")->nth(3, 2)->toString());
        static::assertSame("ab\n", S::create("ab\n")->nth(1)->toString());
        static::assertSame('a', S::create("ab\n")->nth(0)->toString());
        static::assertSame('', S::create('ab')->nth(2, 2)->toString());
        static::assertSame('', S::create('')->nth(0)->toString());
    }

    /**
     * Not only the case of the letters in ASCII.
     */
    public function testInIgnoresTheCaseOfAllLetters()
    {
        static::assertTrue(S::create('äÖ')->in('fÄöÜ', false));
        static::assertFalse(S::create('äÖ')->in('fÄöÜ'));
        static::assertFalse(S::create('ß')->in('fÄöÜ', false));
    }

    /**
     * in(), contains() and the others ignore the case in the encoding of the string.
     */
    public function testSearchIgnoringTheCaseInTheEncoding()
    {
        // "\xC4" is "Ä", "\xE4" is "ä" and "\xF6" is "ö"
        static::assertTrue(S::create("\xE4", 'ISO-8859-1')->in("f\xC4", false));
        static::assertFalse(S::create("\xE4", 'ISO-8859-1')->in("\xF6", false));
        static::assertFalse(S::create("\xE4")->in("\xF6", false));
        static::assertFalse(S::create('foo')->in('', false));

        $stringy = S::create("f\xC4", 'ISO-8859-1');
        static::assertTrue($stringy->contains("\xE4", false));
        static::assertFalse($stringy->contains("\xF6", false));
        static::assertTrue($stringy->containsAll(["\xE4", 'F'], false));
        static::assertFalse($stringy->containsAll(["\xE4", "\xF6"], false));
        static::assertTrue($stringy->containsAny(["\xE4", "\xF6"], false));
        static::assertFalse($stringy->containsAny(["\xF6", "\xFC"], false));

        $apfel = S::create("\xC4pfel", 'ISO-8859-1');
        static::assertTrue($apfel->startsWith("\xE4", false));
        static::assertFalse($apfel->startsWith("\xF6", false));
        static::assertTrue($apfel->startsWithAny(['x', "\xE4P"], false));

        $cafe = S::create("Caf\xE9", 'ISO-8859-1');
        static::assertTrue($cafe->endsWith("F\xC9", false));
        static::assertFalse($cafe->endsWith("\xD6", false));
        static::assertTrue($cafe->endsWithAny(['x', "\xC9"], false));
    }

    /**
     * The default "…" is used in the encoding of the string, or stays UTF-8.
     */
    public function testDefaultAddOnInTheEncoding()
    {
        // "\x85" is "…"
        static::assertSame("\xFCber\x85", S::create("\xFCber foo", 'WINDOWS-1252')->shortenAfterWord(5)->toString());
        static::assertSame("\xFCber\x85", S::create("\xFCber foo.", 'WINDOWS-1252')->extractText('', 5)->toString());
        static::assertSame('foo…', S::create('foo bar', 'ASCII')->shortenAfterWord(5)->toString());
    }

    /**
     * "0" is a string like every other.
     */
    public function testZeroIsAString()
    {
        static::assertSame('Foo', S::create('0Foo')->removeLeft('0')->toString());
        static::assertSame('Foo', S::create('Foo0')->removeRight('0')->toString());
        static::assertTrue(S::create('10')->containsAny(['0']));
        static::assertTrue(S::create('10')->containsAll(['1', '0']));
        static::assertSame('Foo 0 Bar', S::create('foo 0 bar')->titleizeForHumans(['0'])->toString());
    }

    /**
     * Numbers work as keys of $replacements.
     */
    public function testReplacementsWithNumbersAsKeys()
    {
        // PHP makes integers of the keys "1" and "2"
        $replacements = ['1' => 'one', '2' => 'two'];

        static::assertSame('one-two', S::create('1 2')->slugify('-', 'en', $replacements)->toString());
        static::assertSame('one-two', S::create('1 2')->urlify('-', 'en', $replacements)->toString());
        // one after the other, in the order of the array
        static::assertSame('c', S::create('a')->urlify('-', 'en', ['a' => 'b', 'b' => 'c'])->toString());
    }

    /**
     * An empty needle is only found in an empty string.
     */
    public function testReplaceWithEmptyStrings()
    {
        static::assertSame('foo', S::create('')->replace('', 'foo')->toString());
        static::assertSame('', S::create('')->replace('foo', 'bar')->toString());
        static::assertSame('foo', S::create('foo')->replace('', '')->toString());
        static::assertSame('foo', S::create('foo')->replace('', 'bar')->toString());
    }

    public function testReplaceIsCaseSensitiveByDefault()
    {
        static::assertSame('Bàř x', S::create('Bàř bàř')->replace('bàř', 'x')->toString());
        static::assertSame('x x', S::create('Bàř bàř')->replace('bàř', 'x', false)->toString());
    }

    /**
     * @param string[] $strings
     *
     * @return string[]
     */
    private static function convert(array $strings, string $toEncoding, string $fromEncoding): array
    {
        return \array_map(static function (string $string) use ($toEncoding, $fromEncoding): string {
            return \mb_convert_encoding($string, $toEncoding, $fromEncoding);
        }, $strings);
    }
}
