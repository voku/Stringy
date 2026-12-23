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
     * @return array<string, array{0: string, 1: string, 2: array<int, mixed>, 3: string}>
     */
    public static function methodProvider(): array
    {
        return [
            // method => string, method, arguments, expected (all of them are converted to the encoding)
            'afterFirst'            => ['äöüäöü', 'afterFirst', ['ö'], 'üäöü'],
            'afterFirstIgnoreCase'  => ['äöüäöü', 'afterFirstIgnoreCase', ['Ö'], 'üäöü'],
            'afterLast'             => ['äöüäöé', 'afterLast', ['ö'], 'é'],
            'afterLastIgnoreCase'   => ['äöüäöé', 'afterLastIgnoreCase', ['Ö'], 'é'],
            'at'                    => ['äöü', 'at', [1], 'ö'],
            'at, from the end'      => ['äöü', 'at', [-1], 'ü'],
            'beforeFirst'           => ['äöüäöü', 'beforeFirst', ['ö'], 'ä'],
            'beforeFirstIgnoreCase' => ['äöüäöü', 'beforeFirstIgnoreCase', ['Ö'], 'ä'],
            'beforeLast'            => ['äöüäöü', 'beforeLast', ['ö'], 'äöüä'],
            'beforeLastIgnoreCase'  => ['äöüäöü', 'beforeLastIgnoreCase', ['Ö'], 'äöüä'],
            'dasherize'             => ['ÖlÜber äpfel', 'dasherize', [], 'öl-über-äpfel'],
            'delimit'               => ['ÖlÜber äpfel', 'delimit', ['ß'], 'ölßüberßäpfel'],
            'first'                 => ['äöü', 'first', [2], 'äö'],
            'pad'                   => ['äö', 'pad', [5, 'éß', 'left'], 'éßéäö'],
            'padBoth'               => ['äö', 'padBoth', [4, 'é'], 'éäöé'],
            'padLeft'               => ['äö', 'padLeft', [4, 'é'], 'ééäö'],
            'padRight'              => ['äö', 'padRight', [4, 'é'], 'äöéé'],
            'reverse'               => ['äöüß', 'reverse', [], 'ßüöä'],
            'shortenAfterWord'      => ['Öl über Äpfel', 'shortenAfterWord', [9, 'é'], 'Öl überé'],
            'surround'              => ['äöü', 'surround', ['é'], 'éäöüé'],
            'underscored'           => ['ÖlÜber äpfel', 'underscored', [], 'öl_über_äpfel'],
        ];
    }

    /**
     * The result in another encoding is the result in UTF-8, converted.
     *
     * @dataProvider methodProvider
     *
     * @param array<int, mixed> $arguments
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('methodProvider')]
    public function testSameResultAsWithUtf8(string $str, string $method, array $arguments, string $expected)
    {
        foreach (['UTF-8', 'ISO-8859-1', 'UTF-16BE'] as $encoding) {
            $argumentsInEncoding = [];
            foreach ($arguments as $argument) {
                $argumentsInEncoding[] = \is_string($argument) && $argument !== 'left'
                    ? \mb_convert_encoding($argument, $encoding, 'UTF-8')
                    : $argument;
            }

            $result = S::create(\mb_convert_encoding($str, $encoding, 'UTF-8'), $encoding)->{$method}(...$argumentsInEncoding);

            static::assertInstanceOf(S::class, $result);
            static::assertSame($encoding, $result->getEncoding());
            static::assertSame($expected, \mb_convert_encoding($result->toString(), 'UTF-8', $encoding), $encoding);
        }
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
}
