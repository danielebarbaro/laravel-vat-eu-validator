<?php

namespace Danielebarbaro\LaravelVatEuValidator\Tests;

use Danielebarbaro\LaravelVatEuValidator\VatValidator;
use Danielebarbaro\LaravelVatEuValidator\VatValidatorServiceProvider;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class VatValidatorTest extends TestCase
{
    protected VatValidator $validator;

    protected string $fake_vat;

    protected function setUp(): void
    {
        parent::setUp();

        $this->validator = resolve(VatValidator::class);
        $this->fake_vat = 'IT12345678901';
    }

    protected function getPackageProviders($app): array
    {
        return [
            VatValidatorServiceProvider::class,
        ];
    }

    public function testVatValidFormatFail(): void
    {
        self::assertFalse($this->validator->validateFormat($this->fake_vat));
    }

    #[DataProvider('invalidVatFormatsProvider')]
    public function testVatFormatAlternationLeakage(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validXiVatFormatsProvider')]
    public function testXiVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidXiVatFormatsProvider')]
    public function testXiVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validFrVatFormatsProvider')]
    public function testFrVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidFrVatFormatsProvider')]
    public function testFrVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validChVatFormatsProvider')]
    public function testChVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidChVatFormatsProvider')]
    public function testChVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validBeVatFormatsProvider')]
    public function testBeVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidBeVatFormatsProvider')]
    public function testBeVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validAtVatFormatsProvider')]
    public function testAtVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidAtVatFormatsProvider')]
    public function testAtVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validSiVatFormatsProvider')]
    public function testSiVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidSiVatFormatsProvider')]
    public function testSiVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validIeVatFormatsProvider')]
    public function testIeVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidIeVatFormatsProvider')]
    public function testIeVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validNlVatFormatsProvider')]
    public function testNlVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidNlVatFormatsProvider')]
    public function testNlVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validItVatFormatsProvider')]
    public function testItVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidItVatFormatsProvider')]
    public function testItVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validDeVatFormatsProvider')]
    public function testDeVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidDeVatFormatsProvider')]
    public function testDeVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validPlVatFormatsProvider')]
    public function testPlVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidPlVatFormatsProvider')]
    public function testPlVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validPtVatFormatsProvider')]
    public function testPtVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidPtVatFormatsProvider')]
    public function testPtVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validDkVatFormatsProvider')]
    public function testDkVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidDkVatFormatsProvider')]
    public function testDkVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validFiVatFormatsProvider')]
    public function testFiVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidFiVatFormatsProvider')]
    public function testFiVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validLuVatFormatsProvider')]
    public function testLuVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidLuVatFormatsProvider')]
    public function testLuVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validEeVatFormatsProvider')]
    public function testEeVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidEeVatFormatsProvider')]
    public function testEeVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validMtVatFormatsProvider')]
    public function testMtVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidMtVatFormatsProvider')]
    public function testMtVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validHrVatFormatsProvider')]
    public function testHrVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidHrVatFormatsProvider')]
    public function testHrVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validCyVatFormatsProvider')]
    public function testCyVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidCyVatFormatsProvider')]
    public function testCyVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validSeVatFormatsProvider')]
    public function testSeVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidSeVatFormatsProvider')]
    public function testSeVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validElVatFormatsProvider')]
    public function testElVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidElVatFormatsProvider')]
    public function testElVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validLtVatFormatsProvider')]
    public function testLtVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidLtVatFormatsProvider')]
    public function testLtVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validLvVatFormatsProvider')]
    public function testLvVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidLvVatFormatsProvider')]
    public function testLvVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validCzVatFormatsProvider')]
    public function testCzVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidCzVatFormatsProvider')]
    public function testCzVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validSkVatFormatsProvider')]
    public function testSkVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidSkVatFormatsProvider')]
    public function testSkVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validBgVatFormatsProvider')]
    public function testBgVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidBgVatFormatsProvider')]
    public function testBgVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validRoVatFormatsProvider')]
    public function testRoVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidRoVatFormatsProvider')]
    public function testRoVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('validEsVatFormatsProvider')]
    public function testEsVatValidFormat(string $vat_number): void
    {
        self::assertTrue($this->validator->validateFormat($vat_number));
    }

    #[DataProvider('invalidEsVatFormatsProvider')]
    public function testEsVatInvalidFormat(string $vat_number): void
    {
        self::assertFalse($this->validator->validateFormat($vat_number));
    }

    /**
     * Numbers whose alternation branches used to match unanchored.
     *
     * @return array<string, array<string>>
     */
    public static function invalidVatFormatsProvider(): array
    {
        return [
            'ES leakage test' => ['ESXX12345678AYY'],
            'IE leakage test' => ['IEXX1234567WAYY'],
            'GB leakage test' => ['GBXX123456789012YY'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validXiVatFormatsProvider(): array
    {
        return [
            'XI valid standard 9 digits' => ['XI980780684'],
            'XI valid 12 digits' => ['XI980780684001'],
            'XI valid other' => ['XI432525179'],
            'XI valid special prefix GD' => ['XIGD123'],
            'XI valid special prefix HA' => ['XIHA567'],
            'XI valid lowercase' => ['xi980780684'],
            'XI valid with surrounding spaces' => [' XI980780684 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidXiVatFormatsProvider(): array
    {
        return [
            'XI invalid 8 digits' => ['XI12345678'],
            'XI invalid 10 digits' => ['XI1234567890'],
            'XI invalid 13 digits' => ['XI1234567890123'],
            'XI invalid characters' => ['XIA12345678'],
            'XI invalid GD too short' => ['XIGD12'],
            'XI invalid HA too long' => ['XIHA1234'],
            'XI invalid unknown prefix' => ['XIZZ123'],
            'XI leakage test' => ['XIXX123456789012YY'],
            'XI invalid check digits' => ['XI802311781'],
            'XI invalid sequential digits' => ['XI123456789'],
            'XI invalid GD above 499' => ['XIGD500'],
            'XI invalid HA below 500' => ['XIHA123'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validFrVatFormatsProvider(): array
    {
        return [
            'FR valid numeric key (Modulo 97)' => ['FR40303265045'],
            'FR valid numeric key from the official example' => ['FR83404833048'],
            'FR valid numeric key with a leading zero' => ['FR04409414364'],
            'FR valid SIREN with leading zeros' => ['FR34000123456'],
            'FR valid letter key' => ['FRK7399859412'],
            'FR valid alphanumeric key' => ['FR4Z123456782'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidFrVatFormatsProvider(): array
    {
        return [
            'FR invalid modulo 97 key' => ['FR41303265045'],
            'FR forbidden letter O in first key char' => ['FRO0303265045'],
            'FR forbidden letter I in first key char' => ['FRI0303265045'],
            'FR forbidden letter O in second key char' => ['FR1O303265045'],
            'FR forbidden letter I in second key char' => ['FR1I303265045'],
            'FR SIREN too short' => ['FR4030326504'],
            'FR SIREN too long' => ['FR403032650456'],
            'FR invalid letter key' => ['FRK7399859312'],
            'FR invalid other letter key' => ['FRL7399859412'],
            'FR invalid SIREN check digit with a matching numeric key' => ['FR92409414264'],
            'FR invalid made-up letter key' => ['FRHU356000000'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validBeVatFormatsProvider(): array
    {
        return [
            'BE valid starting with 0' => ['BE0417497106'],
            'BE valid starting with 1' => ['BE1001234592'],
            'BE valid with check digits 97' => ['BE0000009797'],
            'BE valid lowercase' => ['be0202239951'],
            'BE valid with surrounding spaces' => [' BE0403227515 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidBeVatFormatsProvider(): array
    {
        return [
            'BE invalid starting with 2' => ['BE2123456789'],
            'BE invalid starting with 9' => ['BE9123456789'],
            'BE invalid 9 digits' => ['BE012345678'],
            'BE invalid 11 digits' => ['BE01234567890'],
            'BE invalid letters' => ['BE012345678A'],
            'BE invalid check digits' => ['BE0417497107'],
            'BE invalid check digits 00 instead of 97' => ['BE0000009700'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validAtVatFormatsProvider(): array
    {
        return [
            'AT valid U + 8 digits' => ['ATU13585627'],
            'AT valid check digit 0' => ['ATU54300000'],
            'AT valid lowercase' => ['atu46080404'],
            'AT valid with surrounding spaces' => [' ATU61195628 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidAtVatFormatsProvider(): array
    {
        return [
            'AT invalid letters after U' => ['ATU1234567A'],
            'AT invalid missing U' => ['AT123456789'],
            'AT invalid 7 digits' => ['ATU1234567'],
            'AT invalid 9 digits' => ['ATU123456789'],
            'AT invalid check digit' => ['ATU13585628'],
            'AT invalid swapped digits' => ['ATU61191628'],
            'AT invalid sequential digits' => ['ATU12345678'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validSiVatFormatsProvider(): array
    {
        return [
            'SI valid 8 digits' => ['SI26808498'],
            'SI valid starting with 9' => ['SI92351069'],
            'SI valid lowercase' => ['si50223054'],
            'SI valid with surrounding spaces' => [' SI56951442 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidSiVatFormatsProvider(): array
    {
        return [
            'SI invalid leading zero' => ['SI01234567'],
            'SI invalid 7 digits' => ['SI1234567'],
            'SI invalid 9 digits' => ['SI123456789'],
            'SI invalid letters' => ['SI1234567A'],
            'SI invalid check digit' => ['SI26808499'],
            'SI invalid sequential digits' => ['SI12345678'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validIeVatFormatsProvider(): array
    {
        return [
            'IE valid current style' => ['IE6388047V'],
            'IE valid current style with a second letter' => ['IE6433435OA'],
            'IE valid current style with W as second letter' => ['IE6433435FW'],
            'IE valid old style with a letter' => ['IE8D79739I'],
            'IE valid old style with a plus sign' => ['IE1+23456W'],
            'IE valid old style with an asterisk' => ['IE1*23456W'],
            'IE valid lowercase' => ['ie6388047v'],
            'IE valid with surrounding spaces' => [' IE6388047V '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidIeVatFormatsProvider(): array
    {
        return [
            'IE invalid all digits' => ['IE12345678'],
            'IE invalid all letters' => ['IEABCDEFGH'],
            'IE invalid missing check letter' => ['IE1234567'],
            'IE invalid check letter out of range' => ['IE1234567X'],
            'IE invalid second letter out of range' => ['IE1234567FZ'],
            'IE invalid old style too short' => ['IE1A2345A'],
            'IE invalid old style check letter out of range' => ['IE1A23456X'],
            'IE invalid too long' => ['IE1234567FAB'],
            'IE invalid check letter' => ['IE6433435E'],
            'IE invalid second letter' => ['IE6433435OB'],
            'IE invalid old style check letter' => ['IE8D79729I'],
            'IE invalid mistyped digit' => ['IE4731823H'],
        ];
    }

    public static function validChVatFormatsProvider(): array
    {
        return [
            'CH valid 6 digits' => ['CH123456'],
            'CH valid E + 9 digits' => ['CHE107787577'],
            'CH valid E + 9 digits + TVA' => ['CHE107787577TVA'],
            'CH valid E + 9 digits + MWST' => ['CHE107787577MWST'],
            'CH valid E + 9 digits + IVA' => ['CHE107787577IVA'],
            'CH valid E + 9 digits + space + TVA' => ['CHE107787577 TVA'],
            'CH valid E + 9 digits + space + MWST' => ['CHE107787577 MWST'],
            'CH valid E + 9 digits + space + IVA' => ['CHE107787577 IVA'],
            'CH valid other UID' => ['CHE100155212'],
            'CH valid lowercase 6 digits' => ['ch123456'],
            'CH valid lowercase E + 9 digits' => ['che107787577'],
            'CH valid E + 9 digits + lowercase suffix' => ['CHE107787577tva'],
        ];
    }

    public static function invalidChVatFormatsProvider(): array
    {
        return [
            'CH invalid 5 digits' => ['CH12345'],
            'CH invalid 7 digits' => ['CH1234567'],
            'CH invalid E + 8 digits' => ['CHE12345678'],
            'CH invalid E + 10 digits' => ['CHE1234567890'],
            'CH invalid suffix' => ['CHE123456789XYZ'],
            'CH invalid partial suffix' => ['CHE123456789TV'],
            'CH invalid first letter' => ['CHA123456'],
            'CH invalid E + 9 digits + invalid suffix' => ['CHE123456789ABC'],
            'CH invalid E + 9 digits + space + invalid suffix' => ['CHE123456789 ABC'],
            'CH invalid double suffix' => ['CHE123456789TVAMWST'],
            'CH invalid special chars' => ['CH12-34-56'],
            'CH invalid missing E' => ['CH123456789TVA'],
            'CH invalid check digit' => ['CHE107787578'],
            'CH invalid check digit with suffix' => ['CHE100155213 MWST'],
            'CH invalid sequential digits' => ['CHE123456789'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validNlVatFormatsProvider(): array
    {
        return [
            'NL valid eleven test' => ['NL002065538B01'],
            'NL valid eleven test with another suffix' => ['NL001671248B03'],
            'NL valid modulo 97 from the official example' => ['NL000099998B57'],
            'NL valid lowercase' => ['nl002065538b01'],
            'NL valid with surrounding spaces' => [' NL002065538B01 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidNlVatFormatsProvider(): array
    {
        return [
            'NL invalid eleven test' => ['NL002065539B01'],
            'NL invalid modulo 97' => ['NL000099998B58'],
            'NL invalid sequential digits' => ['NL123456789B01'],
            'NL invalid all zeros' => ['NL000000000B01'],
            'NL invalid suffix 00' => ['NL002065538B00'],
            'NL invalid missing B' => ['NL00206553801'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validItVatFormatsProvider(): array
    {
        return [
            'IT valid office code 015' => ['IT00743110157'],
            'IT valid office code 100' => ['IT09596821000'],
            'IT valid office code 120' => ['IT02153481201'],
            'IT valid office code 999' => ['IT00118439991'],
            'IT valid lowercase' => ['it00743110157'],
        ];
    }

    /**
     * Numbers whose Luhn check digit is correct.
     *
     * @return array<string, array<string>>
     */
    public static function invalidItVatFormatsProvider(): array
    {
        return [
            'IT invalid office code 000' => ['IT00743110009'],
            'IT invalid office code 101' => ['IT00743111015'],
            'IT invalid office code 119' => ['IT00743111197'],
            'IT invalid office code 500' => ['IT00743115008'],
            'IT invalid taxpayer number of zeros' => ['IT00000000018'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validDeVatFormatsProvider(): array
    {
        return [
            'DE valid' => ['DE811363057'],
            'DE valid check digit 0' => ['DE129390950'],
            'DE valid lowercase' => ['de129304291'],
            'DE valid with surrounding spaces' => [' DE195131068 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidDeVatFormatsProvider(): array
    {
        return [
            'DE invalid check digit' => ['DE811363058'],
            'DE invalid swapped digits' => ['DE813913875'],
            'DE invalid sequential digits' => ['DE123456789'],
            'DE invalid leading zero' => ['DE012345679'],
            'DE invalid 8 digits' => ['DE81136305'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validPlVatFormatsProvider(): array
    {
        return [
            'PL valid' => ['PL5211355116'],
            'PL valid other' => ['PL5840304472'],
            'PL valid lowercase' => ['pl5342152448'],
            'PL valid with surrounding spaces' => [' PL5423074698 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidPlVatFormatsProvider(): array
    {
        return [
            'PL invalid check digit' => ['PL5211355117'],
            'PL invalid remainder 10' => ['PL1234567890'],
            'PL invalid 9 digits' => ['PL521135511'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validPtVatFormatsProvider(): array
    {
        return [
            'PT valid' => ['PT501507930'],
            'PT valid check digit 0 from remainder 1' => ['PT500019720'],
            'PT valid lowercase' => ['pt500135495'],
            'PT valid with surrounding spaces' => [' PT501964843 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidPtVatFormatsProvider(): array
    {
        return [
            'PT invalid check digit' => ['PT501507931'],
            'PT invalid leading zero' => ['PT012345679'],
            'PT invalid 8 digits' => ['PT50150793'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validDkVatFormatsProvider(): array
    {
        return [
            'DK valid' => ['DK13585628'],
            'DK valid other' => ['DK25863526'],
            'DK valid with spaces between pairs' => ['DK13 58 56 28'],
            'DK valid lowercase' => ['dk10503280'],
            'DK valid with surrounding spaces' => [' DK32271502 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidDkVatFormatsProvider(): array
    {
        return [
            'DK invalid check digit' => ['DK13585627'],
            'DK invalid swapped digits' => ['DK11965658'],
            'DK invalid sequential digits' => ['DK12345678'],
            'DK invalid leading zero' => ['DK01234560'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validFiVatFormatsProvider(): array
    {
        return [
            'FI valid' => ['FI02459042'],
            'FI valid other' => ['FI20774740'],
            'FI valid lowercase' => ['fi09826511'],
            'FI valid with surrounding spaces' => [' FI24416318 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidFiVatFormatsProvider(): array
    {
        return [
            'FI invalid check digit' => ['FI02459043'],
            'FI invalid sequential digits' => ['FI12345678'],
            'FI invalid 7 digits' => ['FI0245904'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validLuVatFormatsProvider(): array
    {
        return [
            'LU valid' => ['LU15027442'],
            'LU valid other' => ['LU10590281'],
            'LU valid lowercase' => ['lu19406747'],
            'LU valid with surrounding spaces' => [' LU22991225 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidLuVatFormatsProvider(): array
    {
        return [
            'LU invalid check digits' => ['LU15027443'],
            'LU invalid sequential digits' => ['LU12345678'],
            'LU invalid check digits above 88' => ['LU00000089'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validEeVatFormatsProvider(): array
    {
        return [
            'EE valid' => ['EE100931558'],
            'EE valid other' => ['EE100594102'],
            'EE valid lowercase' => ['ee100523487'],
            'EE valid with surrounding spaces' => [' EE100832107 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidEeVatFormatsProvider(): array
    {
        return [
            'EE invalid check digit' => ['EE100931559'],
            'EE invalid swapped digits' => ['EE100941558'],
            'EE invalid sequential digits' => ['EE123456789'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validMtVatFormatsProvider(): array
    {
        return [
            'MT valid' => ['MT10396417'],
            'MT valid other' => ['MT17025737'],
            'MT valid lowercase' => ['mt11679112'],
            'MT valid with surrounding spaces' => [' MT19661023 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidMtVatFormatsProvider(): array
    {
        return [
            'MT invalid check digit' => ['MT10396418'],
            'MT invalid sequential digits' => ['MT12345678'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validHrVatFormatsProvider(): array
    {
        return [
            'HR valid' => ['HR33392005961'],
            'HR valid lowercase' => ['hr33392005961'],
            'HR valid with surrounding spaces' => [' HR33392005961 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidHrVatFormatsProvider(): array
    {
        return [
            'HR invalid check digit' => ['HR33392005962'],
            'HR invalid sequential digits' => ['HR12345678901'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validCyVatFormatsProvider(): array
    {
        return [
            'CY valid' => ['CY10259033P'],
            'CY valid other' => ['CY10274231F'],
            'CY valid starting with 0' => ['CY00632993F'],
            'CY valid lowercase' => ['cy10246672x'],
            'CY valid with surrounding spaces' => [' CY10285193Z '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidCyVatFormatsProvider(): array
    {
        return [
            'CY invalid check letter' => ['CY10259033Z'],
            'CY invalid mistyped digit' => ['CY10246672F'],
            'CY invalid starting with 12' => ['CY12000000F'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validSeVatFormatsProvider(): array
    {
        return [
            'SE valid' => ['SE556200077701'],
            'SE valid other' => ['SE202100500001'],
            'SE valid lowercase' => ['se556759324801'],
            'SE valid with surrounding spaces' => [' SE556043606401 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidSeVatFormatsProvider(): array
    {
        return [
            'SE invalid check digit' => ['SE556200077801'],
            'SE invalid suffix' => ['SE556200077702'],
            'SE invalid sequential digits' => ['SE123456789101'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validElVatFormatsProvider(): array
    {
        return [
            'EL valid' => ['EL094012834'],
            'EL valid other' => ['EL082499478'],
            'EL valid lowercase' => ['el039868210'],
            'EL valid with surrounding spaces' => [' EL094237076 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidElVatFormatsProvider(): array
    {
        return [
            'EL invalid check digit' => ['EL094012835'],
            'EL invalid sequential digits' => ['EL123456789'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validLtVatFormatsProvider(): array
    {
        return [
            'LT valid 9 digits' => ['LT119511515'],
            'LT valid 12 digits' => ['LT100001919017'],
            'LT valid 12 digits using the second weights' => ['LT100004801610'],
            'LT valid lowercase' => ['lt235449811'],
            'LT valid with surrounding spaces' => [' LT290068995116 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidLtVatFormatsProvider(): array
    {
        return [
            'LT invalid 9 digits check digit' => ['LT119511516'],
            'LT invalid 12 digits check digit' => ['LT100001919018'],
            'LT invalid 9 digits without 1 before the check digit' => ['LT119511259'],
            'LT invalid 12 digits without 1 before the check digit' => ['LT100001919005'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validLvVatFormatsProvider(): array
    {
        return [
            'LV valid legal entity' => ['LV40003521600'],
            'LV valid legal entity starting with 9' => ['LV90000528023'],
            'LV valid old personal code' => ['LV16117519997'],
            'LV valid new personal code' => ['LV32867300679'],
            'LV valid lowercase' => ['lv40103157009'],
            'LV valid with surrounding spaces' => [' LV50003993021 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidLvVatFormatsProvider(): array
    {
        return [
            'LV invalid legal entity checksum' => ['LV40003521601'],
            'LV invalid sequential digits' => ['LV12345678901'],
            'LV invalid old personal code date' => ['LV16137519994'],
            'LV invalid new personal code check digit' => ['LV32867300677'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validCzVatFormatsProvider(): array
    {
        return [
            'CZ valid legal entity' => ['CZ25123891'],
            'CZ valid legal entity starting with 0' => ['CZ00023205'],
            'CZ valid special 9 digits' => ['CZ640903926'],
            'CZ valid 10 digit birth number' => ['CZ7103192745'],
            'CZ valid 10 digit birth number of a woman' => ['CZ7652046248'],
            'CZ valid 9 digit birth number before 1954' => ['CZ391231123'],
            'CZ valid lowercase' => ['cz61989100'],
            'CZ valid with surrounding spaces' => [' CZ6306150004 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidCzVatFormatsProvider(): array
    {
        return [
            'CZ invalid legal entity check digit' => ['CZ25123890'],
            'CZ invalid legal entity starting with 9' => ['CZ91234565'],
            'CZ invalid special 9 digits check digit' => ['CZ640903927'],
            'CZ invalid birth number check digit' => ['CZ7103192746'],
            'CZ invalid birth number month' => ['CZ7113192746'],
            'CZ invalid 9 digit birth number after 1953' => ['CZ551231123'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validSkVatFormatsProvider(): array
    {
        return [
            'SK valid legal entity' => ['SK2022749619'],
            'SK valid legal entity other' => ['SK1078449064'],
            'SK valid birth number' => ['SK7103192745'],
            'SK valid lowercase' => ['sk2020237945'],
            'SK valid with surrounding spaces' => [' SK2021853504 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidSkVatFormatsProvider(): array
    {
        return [
            'SK invalid check digit' => ['SK2022749618'],
            'SK invalid leading zero' => ['SK0122749616'],
            'SK invalid third digit' => ['SK2012749618'],
            'SK invalid birth number check digit' => ['SK7103192746'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validBgVatFormatsProvider(): array
    {
        return [
            'BG valid legal entity' => ['BG175074752'],
            'BG valid legal entity other' => ['BG131202360'],
            'BG valid EGN' => ['BG7523169263'],
            'BG valid EGN born in the 1800s' => ['BG8032056031'],
            'BG valid EGN born in the 2000s' => ['BG7542011030'],
            'BG valid PNF' => ['BG7111042925'],
            'BG valid other taxpayer' => ['BG8019010008'],
            'BG valid lowercase' => ['bg103873594'],
            'BG valid with surrounding spaces' => [' BG200442771 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidBgVatFormatsProvider(): array
    {
        return [
            'BG invalid legal entity check digit' => ['BG175074753'],
            'BG invalid legal entity mistyped digit' => ['BG131172009'],
            'BG invalid 10 digits under every scheme' => ['BG7111042922'],
            'BG invalid sequential digits' => ['BG1234567890'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validRoVatFormatsProvider(): array
    {
        return [
            'RO valid 8 digits' => ['RO18547290'],
            'RO valid 6 digits' => ['RO573768'],
            'RO valid 7 digits' => ['RO1822964'],
            'RO valid lowercase' => ['ro16621241'],
            'RO valid with surrounding spaces' => [' RO24736200 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidRoVatFormatsProvider(): array
    {
        return [
            'RO invalid check digit' => ['RO18547291'],
            'RO invalid leading zero' => ['RO0573768'],
            'RO invalid sequential digits' => ['RO1234567890'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function validEsVatFormatsProvider(): array
    {
        return [
            'ES valid legal entity with check digit' => ['ESA28184661'],
            'ES valid legal entity with check letter' => ['ESQ2818015F'],
            'ES valid resident' => ['ES54362315K'],
            'ES valid foreigner X' => ['ESX5253868R'],
            'ES valid foreigner Y' => ['ESY5277343F'],
            'ES valid foreigner Z' => ['ESZ5277343K'],
            'ES valid individual without DNI or NIE' => ['ESM1234567L'],
            'ES valid lowercase' => ['esb58378431'],
            'ES valid with surrounding spaces' => [' ESB64717838 '],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function invalidEsVatFormatsProvider(): array
    {
        return [
            'ES invalid legal entity check digit' => ['ESB64717839'],
            'ES invalid legal entity check letter' => ['ESK2814015F'],
            'ES invalid resident check letter' => ['ES54362415K'],
            'ES invalid foreigner check letter' => ['ESX2322300W'],
            'ES invalid legal entity letter' => ['ESI1234567D'],
        ];
    }

    public function testVatValidFormat(): void
    {
        self::assertTrue($this->validator->validateFormat('IT10648200011'));
    }

    public function testVatWrongFormat(): void
    {
        $vat_numbers = [
            '',
            'IT1234567890',
            'HU23395381',
            'IT12345',
            'foobar123',
        ];
        foreach ($vat_numbers as $vat) {
            self::assertFalse($this->validator->validateFormat($vat));
        }
    }

    public function testVatExist(): void
    {
        self::assertFalse($this->validator->validateExistence($this->fake_vat));
    }

    public function testVatValid(): void
    {
        self::assertFalse($this->validator->validate($this->fake_vat));
    }

    public function testLuhnCheck(): void
    {
        self::assertIsInt($this->validator->luhnCheck($this->fake_vat));
        self::assertNotEquals(0, $this->validator->luhnCheck($this->fake_vat));
    }

    public function testHuVatValidFormat(): void
    {
        self::assertTrue($this->validator->validateFormat('HU28395515'));
    }

    public function testHuVatInvalidFormat(): void
    {
        self::assertFalse($this->validator->validateFormat('HU28395514'));
    }
}
