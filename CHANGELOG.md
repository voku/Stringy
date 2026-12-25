# Changelog

### 8.3.1 (2026-12-25)
- fix: PHPStan accepts a language with a region, e.g. "uk_UA", in "slugify()", "toAscii()" and "urlify()", which it reported as an error; only PHPDoc changes

### 8.3.0 (2026-12-24)
- update vendor lib "voku/portable-utf8" to "^7.2.0": the methods below have a parameter for the encoding there now, and Stringy passes it on
- fix: an encoding other than UTF-8 gives the same result as UTF-8 in "after()", "before()", "capitalizePersonalName()", "chars()", "chunk()", "collapseWhitespace()", "extractSpecialCharacters()", "hardWrap()", "hasLowerCase()", "hasUpperCase()", "hexDecode()", "hexEncode()", "humanize()", "is()", "isAlpha()", "isAlphanumeric()", "isBlank()", "isHtml()", "isLowerCase()", "isPrintable()", "isPunctuation()", "isUpperCase()", "isWhitespace()", "kebabCase()", "lineWrap()", "lineWrapAfterWord()", "lines()", "pascalCase()", "regexReplace()", "slugify()", "snakeCase()", "softWrap()", "split()", "stripWhitespace()", "stripeCssMediaQueries()", "stripeEmptyHtmlTags()", "studlyCase()", "toAscii()", "toTransliterate()", "trim()", "trimLeft()", "trimRight()", "urlify()", "words()" and the "...Collection()" variants. Before, most of them gave an empty string for a string such as "Größe" in ISO-8859-1, and "slugify()" gave "gre" (now "grosse")
  - the other strings that a method takes, e.g. $pattern, $separator, $unknown and $replacements, are in the encoding of the string; the defaults, e.g. "\n", work in every encoding
  - HTML-ENTITIES: "hexDecode()", "hexEncode()", "is()", "slugify()", "toAscii()", "toTransliterate()", "urlify()" and "utf8ify()" still take an entity as the text that it is, so that "&lt;" never becomes "<"
- fix: "replace()" and "replaceAll()" ignoring the case find all letters in an encoding other than UTF-8, too, not only those in ASCII
- fix: "utf8ify()" converts from the encoding of the string, and its result is marked as UTF-8. A string that is already UTF-8 must be marked as such, not e.g. as ISO-8859-1
- fix: "toLowerCase()", "toUpperCase()" and "toTitleCase()" keep a letter whose other case the encoding does not have, e.g. "ÿ" in ISO-8859-1 (was "?"). $tryToKeepStringLength and $lang of the first two work in an encoding other than UTF-8
- fix: "&lt;" in HTML-ENTITIES stays an entity in "toLowerCase()", "toUpperCase()", "toTitleCase()", "substringOf()", "substringOfIgnoreCase()", "lastSubstringOf()" and "lastSubstringOfIgnoreCase()" (was "<")

### 8.2.0 (2026-12-23)
- update vendor lib "voku/portable-utf8" to "^7.1.7" and "voku/portable-ascii" to "^3.1.2": what Stringy did on its own is now done there, and Stringy calls it: "at()", "offsetGet()", "in()", "replace()", "replaceAll()", "surround()", "toSpaces()", "toTabs()" and "underscored()"
- changed (output): "voku/portable-ascii" 3.1.1 and 3.1.2 change some slugs and results of "toAscii()": e.g. "ǯuâkk" -> "zuakk" (was "uakk") and "বাড়ি" -> "bari" (was "badi"), see its CHANGELOG. "titleize()" ends a word with "ς": "ΩΣ" -> "Ως" (was "Ωσ"), before PHP 8.3 also "ΟΔΟΣ" -> "Οδος" (was "Οδοσ")
- fix: methods keep the encoding of the string: the results of "afterFirst()", "afterLast()", "beforeLast()", "pad()", "padBoth()", "padLeft()", "padRight()", "words()", the "...IgnoreCase()" variants, "urlDecode()", "urlDecodeRaw()", "urlEncode()" and "urlEncodeRaw()" were always marked as UTF-8 (encoded URL text is ASCII, also for UTF-16 and UTF-32)
- fix: an encoding other than UTF-8 gives the same result as UTF-8 (except for a letter whose other case the encoding does not have, e.g. "ÿ" in ISO-8859-1: it stays as it is) in "dasherize()", "delimit()", "reverse()", "shortenAfterWord()", "shuffle()" and "underscored()" (it was not passed on), and in "camelize()", "extractText()", "replaceFirst()", "replaceLast()", "safeTruncate()", "snakeize()", "swapCase()", "titleize()", "titleizeForHumans()" and others (see the CHANGELOG of voku/portable-utf8 7.1.7)
- fix: "0" is a string like every other in "containsAll()", "containsAny()", "removeLeft()", "removeRight()" and "titleizeForHumans()": "s('0Foo')->removeLeft('0')" gave "0Foo" and is now "Foo"
- fix: "swapCase()" of characters whose other case has another number of bytes, e.g. "İ", no longer destroys the text after them
- fix: "replace()" and "replaceAll()" ignoring the case take "$1" in the replacement as text
- fix: "slugify()" and "urlify()" with numbers as keys of $replacements, e.g. "['1' => 'one']", no longer throw a TypeError
- fix: "appendRandomString()" takes the characters of $possibleChars in the encoding of the string (for UTF-16 and UTF-32, pass $possibleChars in this encoding: the default characters are ASCII; "appendPassword()" has no such parameter and does not work with these two, as before)
- fix: "nth()" counts line breaks as characters: s("ab\ncd")->nth(2) gave "ad" and is now "a\nd"
- fix: "in()" ignores the case of all letters, not only of ASCII letters (which PHP itself no longer does since 8.2). "in()", "contains()", "containsAll()", "containsAny()", "startsWith()", "startsWithAny()", "endsWith()" and "endsWithAny()" ignoring the case use the encoding of the string
- fix: "endsWith()" and "endsWithAny()" ignoring the case are no longer true for "?" if the string ends with a letter such as "é"
- fix: "…", the default of "shortenAfterWord()" and "extractText()", is in the encoding of the string, if it has this character

### 8.1.0 (2026-12-22)
- changed (output): update vendor lib "voku/portable-ascii" to "^3.1": "toAscii()" and "slugify()" keep letters that they dropped before, so some slugs change, e.g. "Ḥasan" -> "hasan" (was "asan"), "Быкаў" -> "bykau" (was "byka") and "Ludwig ⅩⅣ" -> "ludwig-xiv" (was "ludwig"). "urlify()" changes for a few letters, e.g. "башҡортса" -> "baskortsa" (was "bask-ortsa"). See the CHANGELOG of voku/portable-ascii 3.1.0.
- security: update vendor lib "voku/portable-utf8" to "^7.1.5": "isSerialized()" no longer creates the objects from the string it checks (for an enum, PHP still loads the class, as before)
- docs: the installation example in the README uses the current version

### 8.0.1 (2026-12-18)
- fix: the Composer dist archive no longer ships "infection.json.dist", "phpunit.13.xml.dist" and "renovate.json"

### 8.0.0 (2026-12-17)
- breaking (output): update vendor lib "voku/portable-ascii" to "^3.0" and "voku/portable-utf8" to "^7.0": "toAscii()", "slugify()" and the other transliterating methods give a different output for e.g. Greek (ELOT 743), Hindi / Devanagari, Arabic and Ukrainian text (see the CHANGELOG of voku/portable-ascii 3.0.0)
- breaking: require "voku/urlify" "~6.0" (urlify 6.0 uses "voku/portable-ascii" 3.0 and "voku/portable-utf8" 7.0)
- tests: "charsArrayWithMultiLanguageValues()['Ya']" is now ['Я'] (the Devanagari "य" gives "ya" in portable-ascii 3.0)

### 7.0.1 (2026-04-24)
- fix: improve Composer distribution archive metadata by excluding dev-only files from release archives

### 7.0.0 (2026-04-22)
- fix: clean up Composer distribution archive (add missing .gitattributes export-ignore entries for dev-only files)
- fix "camelize()" + "upperCamelize()" for all-caps input such as "FOO BAR" and "API2URL"
- fix PHP 8.4 compatibility / deprecation warnings
- add proper return types and optimized nullable phpdocs for better PHP / PHPStan compatibility
- add PHP 8.1+ compatibility shim for `JsonSerializable::jsonSerialize()` return type (`JsonSerializableReturnTypeTrait`)
- improve "collection()" handling for single strings, Stringy objects, and "null"; preserve keys in "CollectionStringy::createFromStrings()"
- improve edge-case handling for "appendRandomString()", "at()", "offsetGet()", "lineWrap()", "lineWrapAfterWord()", and truncation-related methods
- update vendor lib "voku/portable-utf8" to "~6.1.0"
- modernize GitHub Actions / PHPUnit configuration and add dependency automation via Dependabot + Renovate
- support PHP 7.1+

### 6.5.3 (2022-03-28)
- "To people of Russia": There is a war in Ukraine right now. The forces of the Russian Federation are attacking civilians.
- use optimized phpdocs for phpstan

### 6.5.2 (2022-01-30)
- update vendor (ASCII)

### 6.5.1 (2022-01-30)
- optimize phpdoc for "titleize"

### 6.5.0 (2022-01-06)
- add "extractIntegers()"
- add "extractSpecialCharacters()"
- add more tests
- fixed some "mixed" phpdocs

### 6.4.4 (2021-12-21
- fix PHP 8.1 compatibility v2 -> thanks @boboldehampsink

### 6.4.3 (2021-12-15)
- fix PHP 8.1 compatibility -> thanks @boboldehampsink

### 6.4.2 (2021-12-08)
- update vendor (UTF-8)

### 6.4.1 (2021-04-07)
- use GitHub Actions
- use optimized phpdocs for phpstan
- use phpdocs (generics) for collections

### 6.4.0 (2020-09-27)
- add "isAscii()"
- add "isBinary()"
- add "isBom()"
- add "isBinary()"
- add "isUrl()"
- add "isUtf8()"
- add "isUtf16()"
- add "isUtf32()"

### 6.3.1 (2020-05-24)
- update vendor (ASCII)

### 6.3.0 (2020-05-14)
- add "callUserFunction()"
- update vendor lib "voku/arrayy"
- move code examples into the code
- use "voku/simple-php-code-parser" for building the "README" 

### 6.2.2 (2020-02-23)
- fix "isEqualsCaseInsensitive()" -> thanks to psalm
- update vendor lib "voku/arrayy"

### 6.2.1 (2020-01-31)
- update vendor lib "voku/arrayy"

### 6.2.0 (2020-01-04)
- add "newLineToHtmlBreak()"
- update vendor lib "voku/arrayy" (support for generics via phpstan & psalm)

### 6.1.0 (2019-12-30)
- use "@psalm-mutation-free"
- update vendor (ASCII)
- update vendor (Arrayy)
- use CollectionStringy() (optional)
- add "nth()"
- add "isSimilar()"
- add "similarity()"
- add "isWhitespace()"
- add "wrap()"
- add "words()"
- add "format()"
- add "chunk()"
- add "isNotEmpty()"
- add "isEquals()"
- add "softWrap()"
- add "hardWrap()"
- add "before()"
- add "after()"
- add "crypt()"
- add "bcrypt()"
- add "encrypt()"
- add "decrypt()"
- add "setInternalEncoding()"
- add "encode()"
- add "isNumeric()"
- add "studlyCase()" (pascalCase)
- add "snakeCase()"
- add "kebabCase()"
- add "appendStringy()"
- add "prependStringy()"
- add "urlEncodeRaw()"
- add "urlEncode()"
- add "urlDecodeRaw()" / "urlDecodeRawMulti()"
- add "urlDecode()" / "urlDecodeMulti()"


### 6.0.2 (2019-11-17)
- update "Arrayy" (collection lib)
- fix errors reported by psalm


### 6.0.1 (2019-10-14)
- update "Portable ASCII" from v1.2 -> v1.3


### 6.0.0 (2019-09-28)
- breaking-change: we always use language "en" instead of "de" as default
- breaking-change: "urlify()" has changed parameter order ($strToLower was replaced with $replacements)


### 5.2.0 (2019-09-07)
- update "slugify" -> use the Portable ASCII lib


### 5.1.1 (2019-08-21)
- extend "titleize" -> allow to specify what a word is
- extend "slugify" -> allow to specify replacements in the string
- optimize the regex for unicode strings


### 5.1.0 (2019-06-25)
- add CollectionStringy - StaticStringy::collection()
- "Implemented JsonSerializable" | thanks @ifcanduela
- "fix for the Greek letter Theta" | thanks @nikosv


### 5.0.3 (2019-06-24)
- fix regex for php 7.3


### 5.0.2 (2019-04-21)
- fix issues reported by phpstan (level 7)
- update vendor (better unicode support for regex stuff)


### 5.0.1 (2019-01-22)
- inline some simple functions
- update vendor


### 5.0.0 (2019-01-11)
- rename "slugify()" into "urlify()"
- re-add original "slugify()" method
- rename "toAscii()" into "toTransliterate()"
- re-add toAscii "slugify()" method
- apply php-cs fixes rules


### 4.1.2 (2018-11-29)
- fix error from "UTF8::remove_html()" with strict types


### 4.1.1 (2018-11-11)
- fix "replaceFirst()" + "replaceLast()"


### 4.1.0 (2018-08-03)
- add "replaceFirst()" + "replaceLast()"
- optimize the performance of almost all methods


### 4.0.2 (2018-01-07)

- set default encoding to UTF-8 (for static method calls) v2


### 4.0.1 (2018-01-07)

- set default encoding to UTF-8 (for static method calls)

 -> THX @ Xdebug + KCachegrind


### 4.0.0 (2017-12-23)

- add Stringy->titleizeForHumans() | thx @HipsterJazzbo
- update "Portable UTF8" from v4 -> v5
 
 -> this is a breaking change without API-changes - but the requirement from 
 "Portable UTF8" has been changed (it no longer requires all polyfills from Symfony)
 

### 3.0.0 (2017-12-03)

- drop support for PHP < 7.0
- use "strict_types"


### 2.1.0 - 2.2.36 (2016-2017)

- use Portable UTF-8 functions 


### 2.1.0 (2015-09-02)

- Added simplified StaticStringy class
- str in Stringy::create and constructor is now optional


### 2.0.0 (2015-07-29)

- Removed StaticStringy class
- Added append, prepend, toBoolean, repeat, between, slice, split, and lines
- camelize/upperCamelize now strip leading dashes and underscores
- titleize converts to lowercase, thus no longer preserving acronyms


### 1.10.0 (2015-07-22)

- Added trimLeft, trimRight
- Added support for unicode whitespace to trim
- Added delimit
- Added indexOf and indexOfLast
- Added htmlEncode and htmlDecode
- Added "Ç" in toAscii()


### 1.9.0 (2015-02-09)

- Added hasUpperCase and hasLowerCase
- Added $removeUnsupported parameter to toAscii()
- Improved toAscii support with additional Unicode spaces, Vietnamese chars,
   and numerous other characters
- Separated the charsArray from toAscii as a protected method that may be
   extended by inheriting classes
- Chars array is cached for better performance


### 1.8.1 (2015-01-08)

- Optimized chars()
- Added "ä Ä Ö Ü"" in toAscii()
- Added support for Unicode spaces in toAscii()
- Replaced instances of self::create() with static::create()
- Added missing test cases for safeTruncate() and longestCommonSuffix()
- Updated Stringy\create() to avoid collision when it already exists


### 1.8.0 (2015-01-03)

- Listed ext-mbstring in composer.json
- Added Stringy\create function for PHP 5.6


### 1.7.0 (2014-10-14)

- Added containsAll and containsAny
- Light cleanup


### 1.6.0 (2014-09-14)

- Added toTitleCase


### 1.5.2 (2014-07-09)

- Announced support for HHVM


### 1.5.1 (2014-04-19)

- Fixed toAscii() failing to remove remaining non-ascii characters
- Updated slugify() to treat dash and underscore as delimiters by default
- Updated slugify() to remove leading and trailing delimiter, if present


### 1.5.0 (2014-03-19)

- Made both str and encoding protected, giving property access to subclasses
- Added getEncoding()
- Fixed isJSON() giving false negatives
- Cleaned up and simplified: replace(), collapseWhitespace(), underscored(),
    dasherize(), pad(), padLeft(), padRight() and padBoth()
- Fixed handling consecutive invalid chars in slugify()
- Removed conflicting hard sign transliteration in toAscii()


### 1.4.0 (2014-02-12)

- Implemented the IteratorAggregate interface, added chars()
- Renamed count() to countSubstr()
- Updated count() to implement Countable interface
- Implemented the ArrayAccess interface with positive and negative indices
- Switched from PSR-0 to PSR-4 autoloading


### 1.3.0 (2013-12-16)

- Additional Bulgarian support for toAscii
- str property made private
- Constructor casts first argument to string
- Constructor throws an InvalidArgumentException when given an array
- Constructor throws an InvalidArgumentException when given an object without
    a __toString method


### 1.2.2 (2013-12-04)

- Updated create function to use late static binding
- Added optional $replacement param to slugify


### 1.2.1 (2013-10-11)

- Cleaned up tests
- Added homepage to composer.json


### 1.2.0 (2013-09-15)

- Fixed pad's use of InvalidArgumentException
- Fixed replace(). It now correctly treats regex special chars as normal chars
- Added additional Cyrillic letters to toAscii
- Added $caseSensitive to contains() and count()
- Added toLowerCase()
- Added toUpperCase()
- Added regexReplace()


### 1.1.0 (2013-08-31)

- Fix for collapseWhitespace()
- Added isHexadecimal()
- Added constructor to Stringy\Stringy
- Added isSerialized()
- Added isJson()


### 1.0.0 (2013-08-1)

- 1.0.0 release
- Added test coverage for Stringy::create and method chaining
- Added tests for returned type
- Fixed StaticStringy::replace(). It was returning a Stringy object instead of string
- Renamed standardize() to the more appropriate toAscii()
- Cleaned up comments and README


### 1.0.0-rc.1 (2013-07-28)

- Release candidate
