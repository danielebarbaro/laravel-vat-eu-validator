<?php

namespace Danielebarbaro\LaravelVatEuValidator;

use Danielebarbaro\LaravelVatEuValidator\Vies\ViesClientInterface;

class VatValidator
{
    /**
     * Regular expression patterns per country code
     *
     * @var array
     * @link http://ec.europa.eu/taxation_customs/vies/faq.html?locale=en#item_11
     */
    protected static array $pattern_expression = [
        'AT' => 'U\d{8}',
        'BE' => '[01]\d{9}',
        'BG' => '\d{9,10}',
        'CH' => '\d{6}|E\d{9}(\s?(TVA|MWST|IVA))?',
        'CY' => '\d{8}[A-Z]',
        'CZ' => '\d{8,10}',
        'DE' => '\d{9}',
        'DK' => '(\d{2} ?){3}\d{2}',
        'EE' => '\d{9}',
        'EL' => '\d{9}',
        'ES' => '[A-Z]\d{7}[A-Z]|\d{8}[A-Z]|[A-Z]\d{8}',
        'FI' => '\d{8}',
        'FR' => '([0-9A-HJ-NP-Z]{2})\d{9}',
        'GB' => '\d{9}|\d{12}|(GD|HA)\d{3}',
        'HR' => '\d{11}',
        'HU' => '\d{8}',
        'IE' => '\d{7}[A-W][A-IW]?|\d[A-Z+*]\d{5}[A-W]',
        'IT' => '\d{11}',
        'LT' => '(\d{9}|\d{12})',
        'LU' => '\d{8}',
        'LV' => '\d{11}',
        'MT' => '\d{8}',
        'NL' => '\d{9}B\d{2}',
        'PL' => '\d{10}',
        'PT' => '\d{9}',
        'RO' => '\d{2,10}',
        'SE' => '\d{12}',
        'SI' => '[1-9]\d{7}',
        'SK' => '\d{10}',
        'XI' => '\d{9}|\d{12}|(GD|HA)\d{3}',
    ];

    /**
     * VatValidator constructor.
     * @param ViesClientInterface $client
     */
    public function __construct(private readonly ViesClientInterface $client)
    {
    }

    /**
     * Return if a country is supported by this validator
     * @param string $country
     * @return bool
     */
    public static function countryIsSupported(string $country): bool
    {
        return isset(self::$pattern_expression[$country]);
    }

    /**
     * Validate a VAT number format.
     * @param string $vatNumber
     * @return bool
     */
    public function validateFormat(string $vatNumber): bool
    {
        $vatNumber = $this->vatCleaner($vatNumber);
        [$country, $number] = $this->splitVat($vatNumber);


        if (! isset(self::$pattern_expression[$country])) {
            return false;
        }

        $validate_rule = preg_match('/^(?:' . self::$pattern_expression[$country] . ')$/', (string) $number) > 0;

        if ($validate_rule && $country === 'IT') {
            return $this->validateItVat($number);
        }

        if ($validate_rule && $country === 'HU') {
            return $this->validateHuVat($number);
        }

        if ($validate_rule && $country === 'FR') {
            return $this->validateFrVat($number);
        }

        if ($validate_rule && $country === 'BE') {
            return $this->validateBeVat($number);
        }

        if ($validate_rule && $country === 'NL') {
            return $this->validateNlVat($number);
        }

        if ($validate_rule && $country === 'DE') {
            return $this->validateDeVat($number);
        }

        if ($validate_rule && $country === 'AT') {
            return $this->validateAtVat($number);
        }

        if ($validate_rule && $country === 'PL') {
            return $this->validatePlVat($number);
        }

        if ($validate_rule && $country === 'PT') {
            return $this->validatePtVat($number);
        }

        if ($validate_rule && $country === 'SI') {
            return $this->validateSiVat($number);
        }

        if ($validate_rule && $country === 'DK') {
            return $this->validateDkVat($number);
        }

        if ($validate_rule && $country === 'FI') {
            return $this->validateFiVat($number);
        }

        if ($validate_rule && $country === 'LU') {
            return $this->validateLuVat($number);
        }

        if ($validate_rule && $country === 'EE') {
            return $this->validateEeVat($number);
        }

        if ($validate_rule && $country === 'MT') {
            return $this->validateMtVat($number);
        }

        if ($validate_rule && $country === 'HR') {
            return $this->validateHrVat($number);
        }

        if ($validate_rule && $country === 'CY') {
            return $this->validateCyVat($number);
        }

        if ($validate_rule && $country === 'SE') {
            return $this->validateSeVat($number);
        }

        if ($validate_rule && $country === 'EL') {
            return $this->validateElVat($number);
        }

        if ($validate_rule && $country === 'LT') {
            return $this->validateLtVat($number);
        }

        if ($validate_rule && $country === 'LV') {
            return $this->validateLvVat($number);
        }

        if ($validate_rule && $country === 'CZ') {
            return $this->validateCzVat($number);
        }

        if ($validate_rule && $country === 'SK') {
            return $this->validateSkVat($number);
        }

        if ($validate_rule && $country === 'BG') {
            return $this->validateBgVat($number);
        }

        if ($validate_rule && $country === 'RO') {
            return $this->validateRoVat($number);
        }

        if ($validate_rule && $country === 'ES') {
            return $this->validateEsVat($number);
        }

        if ($validate_rule && $country === 'IE') {
            return $this->validateIeVat($number);
        }

        if ($validate_rule && ($country === 'GB' || $country === 'XI')) {
            return $this->validateGbVat($number);
        }

        if ($validate_rule && $country === 'CH') {
            return $this->validateChVat($number);
        }

        return $validate_rule;
    }

    /**
     * Check existence VAT number
     * @param string $vatNumber
     * @return bool
     * @throws Vies\ViesException
     */
    public function validateExistence(string $vatNumber): bool
    {
        $vatNumber = $this->vatCleaner($vatNumber);
        $result = $this->validateFormat($vatNumber);

        if ($result) {
            [$country, $number] = $this->splitVat($vatNumber);
            $result = $this->client->check($country, $number);
        }

        return $result;
    }

    /**
     * A php implementation of Luhn Algo
     *
     * @link https://en.wikipedia.org/wiki/Luhn_algorithm
     * @param  string  $vat
     * @return int
     */
    public static function luhnCheck(string $vat): int
    {
        $sum = 0;
        $vat_array = str_split($vat);
        $counter = count($vat_array);
        for ($index = 0; $index < $counter; ++$index) {
            $value = intval($vat_array[$index]);
            if ($index % 2 !== 0) {
                $value *= 2;
                if ($value > 9) {
                    $value = 1 + ($value % 10);
                }
            }

            $sum += $value;
        }

        return $sum;
    }

    /**
     * Validates a Hungarian VAT number.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateHuVat(string $vatNumber): bool
    {
        $checksum = (int) $vatNumber[7];
        $weights = [9, 7, 3, 1, 9, 7, 3];
        $sum = 0;

        foreach ($weights as $i => $weight) {
            $sum += (int) $vatNumber[$i] * $weight;
        }

        $calculatedChecksum = (10 - ($sum % 10)) % 10;

        return $calculatedChecksum === $checksum;
    }

    /**
     * Validates a French VAT number.
     *
     * Unless it starts with 000 (Monaco), the SIREN ends with a Luhn check
     * digit. A numeric key is (12 + 3 * SIREN) modulo 97. A letter key is
     * read in 0-9 A-H J-N P-Z, and its value v satisfies
     * (SIREN + 1 + v / 11) mod 11 = v mod 11.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateFrVat(string $vatNumber): bool
    {
        $key = substr($vatNumber, 0, 2);
        $siren = substr($vatNumber, 2, 9);

        if (! str_starts_with($siren, '000') && self::luhnCheck($siren) % 10 !== 0) {
            return false;
        }

        if (ctype_digit($key)) {
            return (int) $key === (12 + 3 * ((int) $siren % 97)) % 97;
        }

        $alphabet = '0123456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $value = ctype_digit($key[0])
            ? strpos($alphabet, $key[0]) * 24 + strpos($alphabet, $key[1]) - 10
            : strpos($alphabet, $key[0]) * 34 + strpos($alphabet, $key[1]) - 100;

        return ((int) $siren + 1 + intdiv($value, 11)) % 11 === $value % 11;
    }

    /**
     * Validates a VAT number .
     *
     * @param string $vatNumber Either the full VAT number (incl. country).
     * @return bool
     * @throws Vies\ViesException
     */
    public function validate(string $vatNumber): bool
    {
        return $this->validateFormat($vatNumber) && $this->validateExistence($vatNumber);
    }

    /**
     * @param string $vatNumber
     * @return string
     */
    private function vatCleaner(string $vatNumber): string
    {
        $vatNumber_no_spaces = trim($vatNumber);

        return strtoupper($vatNumber_no_spaces);
    }

    /**
     * @param string $vatNumber
     * @return array
     */
    private function splitVat(string $vatNumber): array
    {
        return [
            substr($vatNumber, 0, 2),
            substr($vatNumber, 2),
        ];
    }

    /**
     * Validates a Belgian VAT number.
     *
     * The last two digits are 97 minus the first eight modulo 97.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateBeVat(string $vatNumber): bool
    {
        $base = (int) substr($vatNumber, 0, 8);

        return (int) substr($vatNumber, 8, 2) === 97 - ($base % 97);
    }

    /**
     * Validates a Dutch VAT number.
     *
     * Numbers derived from an RSIN pass the eleven test on their nine digits.
     * Numbers issued to sole proprietors since 2020 pass ISO 7064 Mod 97-10
     * on the whole number, with N, L and B read as 23, 21 and 11.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateNlVat(string $vatNumber): bool
    {
        $digits = substr($vatNumber, 0, 9);
        $suffix = substr($vatNumber, 10, 2);

        if ((int) $digits === 0 || $suffix === '00') {
            return false;
        }

        $sum = -(int) $digits[8];
        for ($i = 0; $i < 8; ++$i) {
            $sum += (9 - $i) * (int) $digits[$i];
        }

        return $sum % 11 === 0 || (int) ('2321' . $digits . '11' . $suffix) % 97 === 1;
    }

    /**
     * Validates an Italian VAT number.
     *
     * The first seven digits identify the taxpayer and cannot all be zero.
     * The next three are the code of the issuing office: 001 to 100, 120,
     * 121, 888 or 999. The last digit is a Luhn check digit.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateItVat(string $vatNumber): bool
    {
        $office = (int) substr($vatNumber, 7, 3);
        $isOfficeCode = ($office >= 1 && $office <= 100) || in_array($office, [120, 121, 888, 999], true);

        if ((int) substr($vatNumber, 0, 7) === 0 || ! $isOfficeCode) {
            return false;
        }

        return self::luhnCheck($vatNumber) % 10 === 0;
    }

    /**
     * Validates a German VAT number.
     *
     * The first digit is never 0 and the last one is an ISO 7064 Mod 11,10
     * check digit.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateDeVat(string $vatNumber): bool
    {
        if ($vatNumber[0] === '0') {
            return false;
        }

        $product = 10;
        for ($i = 0; $i < 8; ++$i) {
            $sum = ((int) $vatNumber[$i] + $product) % 10;
            $product = (2 * ($sum === 0 ? 10 : $sum)) % 11;
        }

        return (11 - $product) % 10 === (int) $vatNumber[8];
    }

    /**
     * Validates an Austrian VAT number.
     *
     * The last digit is 6 minus the Luhn sum of the seven digits after the
     * U, modulo 10.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateAtVat(string $vatNumber): bool
    {
        $sum = self::luhnCheck(substr($vatNumber, 1, 7));

        return (16 - $sum % 10) % 10 === (int) $vatNumber[8];
    }

    /**
     * Validates a Polish VAT number.
     *
     * The first nine digits weighted 6, 5, 7, 2, 3, 4, 5, 6, 7 sum to the
     * last digit modulo 11. A remainder of 10 is never issued.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validatePlVat(string $vatNumber): bool
    {
        $sum = 0;
        foreach ([6, 5, 7, 2, 3, 4, 5, 6, 7] as $i => $weight) {
            $sum += $weight * (int) $vatNumber[$i];
        }

        return $sum % 11 === (int) $vatNumber[9];
    }

    /**
     * Validates a Portuguese VAT number.
     *
     * The first digit is never 0. The last digit is 11 minus the first eight
     * weighted 9 down to 2, modulo 11, with 10 and 11 written as 0.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validatePtVat(string $vatNumber): bool
    {
        if ($vatNumber[0] === '0') {
            return false;
        }

        $sum = 0;
        for ($i = 0; $i < 8; ++$i) {
            $sum += (9 - $i) * (int) $vatNumber[$i];
        }

        return (11 - $sum % 11) % 11 % 10 === (int) $vatNumber[8];
    }

    /**
     * Validates a Slovenian VAT number.
     *
     * The last digit is 11 minus the first seven weighted 8 down to 2,
     * modulo 11. A result of 10 is written as 0; 11 is never issued.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateSiVat(string $vatNumber): bool
    {
        $sum = 0;
        for ($i = 0; $i < 7; ++$i) {
            $sum += (8 - $i) * (int) $vatNumber[$i];
        }

        $check = 11 - $sum % 11;

        return $check !== 11 && $check % 10 === (int) $vatNumber[7];
    }

    /**
     * Validates a Danish VAT number.
     *
     * The first digit is never 0 and the eight digits weighted 2, 7, 6, 5,
     * 4, 3, 2, 1 sum to a multiple of 11.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateDkVat(string $vatNumber): bool
    {
        $digits = str_replace(' ', '', $vatNumber);

        if ($digits[0] === '0') {
            return false;
        }

        $sum = 0;
        foreach ([2, 7, 6, 5, 4, 3, 2, 1] as $i => $weight) {
            $sum += $weight * (int) $digits[$i];
        }

        return $sum % 11 === 0;
    }

    /**
     * Validates a Finnish VAT number.
     *
     * The eight digits weighted 7, 9, 10, 5, 8, 4, 2, 1 sum to a multiple
     * of 11.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateFiVat(string $vatNumber): bool
    {
        $sum = 0;
        foreach ([7, 9, 10, 5, 8, 4, 2, 1] as $i => $weight) {
            $sum += $weight * (int) $vatNumber[$i];
        }

        return $sum % 11 === 0;
    }

    /**
     * Validates a Luxembourgish VAT number.
     *
     * The last two digits are the first six modulo 89.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateLuVat(string $vatNumber): bool
    {
        return (int) substr($vatNumber, 0, 6) % 89 === (int) substr($vatNumber, 6, 2);
    }

    /**
     * Validates an Estonian VAT number.
     *
     * The nine digits weighted 3, 7, 1, 3, 7, 1, 3, 7, 1 sum to a multiple
     * of 10.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateEeVat(string $vatNumber): bool
    {
        $sum = 0;
        foreach ([3, 7, 1, 3, 7, 1, 3, 7, 1] as $i => $weight) {
            $sum += $weight * (int) $vatNumber[$i];
        }

        return $sum % 10 === 0;
    }

    /**
     * Validates a Maltese VAT number.
     *
     * The first digit is never 0 and the eight digits weighted 3, 4, 6, 7,
     * 8, 9, 10, 1 sum to a multiple of 37.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateMtVat(string $vatNumber): bool
    {
        if ($vatNumber[0] === '0') {
            return false;
        }

        $sum = 0;
        foreach ([3, 4, 6, 7, 8, 9, 10, 1] as $i => $weight) {
            $sum += $weight * (int) $vatNumber[$i];
        }

        return $sum % 37 === 0;
    }

    /**
     * Validates a Croatian VAT number.
     *
     * The last digit is an ISO 7064 Mod 11,10 check digit.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateHrVat(string $vatNumber): bool
    {
        $product = 10;
        for ($i = 0; $i < 10; ++$i) {
            $sum = ((int) $vatNumber[$i] + $product) % 10;
            $product = (2 * ($sum === 0 ? 10 : $sum)) % 11;
        }

        return (11 - $product) % 10 === (int) $vatNumber[10];
    }

    /**
     * Validates a Cypriot VAT number.
     *
     * Numbers never start with 12. The check letter is the digits in odd
     * positions, each mapped to 1, 0, 5, 7, 9, 13, 15, 17, 19 or 21, plus
     * the digits in even positions, modulo 26.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateCyVat(string $vatNumber): bool
    {
        if (str_starts_with($vatNumber, '12')) {
            return false;
        }

        $oddDigitValues = [1, 0, 5, 7, 9, 13, 15, 17, 19, 21];
        $sum = 0;
        for ($i = 0; $i < 8; ++$i) {
            $digit = (int) $vatNumber[$i];
            $sum += $i % 2 === 0 ? $oddDigitValues[$digit] : $digit;
        }

        return chr(ord('A') + $sum % 26) === $vatNumber[8];
    }

    /**
     * Validates a Swedish VAT number.
     *
     * The ten digits of the organisation number end with a Luhn check digit
     * and are followed by 01.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateSeVat(string $vatNumber): bool
    {
        if (! str_ends_with($vatNumber, '01')) {
            return false;
        }

        $sum = 0;
        for ($i = 0; $i < 10; ++$i) {
            $value = (int) $vatNumber[$i] * ($i % 2 === 0 ? 2 : 1);
            $sum += $value > 9 ? $value - 9 : $value;
        }

        return $sum % 10 === 0;
    }

    /**
     * Validates a Greek VAT number.
     *
     * The last digit is the first eight weighted 256 down to 2, modulo 11,
     * modulo 10.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateElVat(string $vatNumber): bool
    {
        $sum = 0;
        for ($i = 0; $i < 8; ++$i) {
            $sum = ($sum + (int) $vatNumber[$i]) * 2;
        }

        return $sum % 11 % 10 === (int) $vatNumber[8];
    }

    /**
     * Validates a Lithuanian VAT number.
     *
     * Both lengths have 1 as their second-to-last digit. The check digit is
     * the other digits weighted 1 to 9 cyclically, modulo 11; a remainder
     * of 10 is recomputed with the weights shifted by two, modulo 11 and 10.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateLtVat(string $vatNumber): bool
    {
        $last = strlen($vatNumber) - 1;

        if ($vatNumber[$last - 1] !== '1') {
            return false;
        }

        $sum = 0;
        for ($i = 0; $i < $last; ++$i) {
            $sum += (1 + $i % 9) * (int) $vatNumber[$i];
        }

        if ($sum % 11 === 10) {
            $sum = 0;
            for ($i = 0; $i < $last; ++$i) {
                $sum += (1 + ($i + 2) % 9) * (int) $vatNumber[$i];
            }
        }

        return $sum % 11 % 10 === (int) $vatNumber[$last];
    }

    /**
     * Validates a Latvian VAT number.
     *
     * Legal entities start above 3 and their digits weighted 9, 1, 4, 8, 3,
     * 10, 2, 5, 7, 6, 1 sum to 3 modulo 11. Personal codes end with 1 plus
     * the first ten weighted 10, 5, 8, 4, 2, 1, 6, 3, 7, 9, modulo 11 and
     * 10; those not starting with 32 begin with a birth date.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateLvVat(string $vatNumber): bool
    {
        if ($vatNumber[0] > '3') {
            $sum = 0;
            foreach ([9, 1, 4, 8, 3, 10, 2, 5, 7, 6, 1] as $i => $weight) {
                $sum += $weight * (int) $vatNumber[$i];
            }

            return $sum % 11 === 3;
        }

        if (! str_starts_with($vatNumber, '32')) {
            $year = 1800 + 100 * (int) $vatNumber[6] + (int) substr($vatNumber, 4, 2);

            if (! checkdate((int) substr($vatNumber, 2, 2), (int) substr($vatNumber, 0, 2), $year)) {
                return false;
            }
        }

        $sum = 1;
        foreach ([10, 5, 8, 4, 2, 1, 6, 3, 7, 9] as $i => $weight) {
            $sum += $weight * (int) $vatNumber[$i];
        }

        return $sum % 11 % 10 === (int) $vatNumber[10];
    }

    /**
     * Validates a Czech VAT number.
     *
     * Legal entities have eight digits, never start with 9 and end with a
     * check digit weighted 8 down to 2. Nine digits starting with 6 have a
     * check digit over the seven in between. Other nine and ten digits are
     * birth numbers.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateCzVat(string $vatNumber): bool
    {
        $length = strlen($vatNumber);

        if ($length === 8) {
            if ($vatNumber[0] === '9') {
                return false;
            }

            $sum = 0;
            for ($i = 0; $i < 7; ++$i) {
                $sum += (8 - $i) * (int) $vatNumber[$i];
            }

            $check = (11 - $sum % 11) % 11;

            return ($check === 0 ? 1 : $check) % 10 === (int) $vatNumber[7];
        }

        if ($length === 9 && $vatNumber[0] === '6') {
            $sum = 0;
            for ($i = 1; $i < 8; ++$i) {
                $sum += (9 - $i) * (int) $vatNumber[$i];
            }

            return (18 - (10 - $sum % 11) % 11) % 10 === (int) $vatNumber[8];
        }

        return $this->isBirthNumber($vatNumber);
    }

    /**
     * Whether a number is a valid Czech or Slovak birth number.
     *
     * Nine-digit numbers were issued until 1953 and carry no check digit.
     * Ten-digit ones end with the first nine modulo 11, modulo 10. Women
     * have 50, and later registrations 20, added to the month.
     *
     * @param string $number
     * @return bool
     */
    private function isBirthNumber(string $number): bool
    {
        $year = 1900 + (int) substr($number, 0, 2);
        $month = (int) substr($number, 2, 2) % 50 % 20;
        $day = (int) substr($number, 4, 2);

        if (strlen($number) === 9) {
            if ($year >= 1980) {
                $year -= 100;
            }

            if ($year > 1953) {
                return false;
            }
        } elseif ($year < 1954) {
            $year += 100;
        }

        if (! checkdate($month, $day, $year)) {
            return false;
        }

        return strlen($number) === 9 || (int) substr($number, 0, 9) % 11 % 10 === (int) $number[9];
    }

    /**
     * Validates a Slovak VAT number.
     *
     * Legal entities never start with 0, have 2, 3, 4, 7, 8 or 9 as their
     * third digit and are divisible by 11. Individuals use their birth
     * number.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateSkVat(string $vatNumber): bool
    {
        if ($this->isBirthNumber($vatNumber)) {
            return true;
        }

        return $vatNumber[0] !== '0'
            && in_array($vatNumber[2], ['2', '3', '4', '7', '8', '9'], true)
            && (int) $vatNumber % 11 === 0;
    }

    /**
     * Validates a Bulgarian VAT number.
     *
     * Nine digits are legal entities, weighted 1 to 8 (or 3 to 10 when that
     * leaves 10) modulo 11. Ten digits are a citizen's EGN, which starts
     * with a birth date, a foreigner's PNF or another taxpayer's number,
     * each with its own weights.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateBgVat(string $vatNumber): bool
    {
        $weightedSum = static function (array $weights) use ($vatNumber): int {
            $sum = 0;
            foreach ($weights as $i => $weight) {
                $sum += $weight * (int) $vatNumber[$i];
            }

            return $sum;
        };

        if (strlen($vatNumber) === 9) {
            $sum = $weightedSum(range(1, 8));

            if ($sum % 11 === 10) {
                $sum = $weightedSum(range(3, 10));
            }

            return $sum % 11 % 10 === (int) $vatNumber[8];
        }

        $check = (int) $vatNumber[9];

        $year = 1900 + (int) substr($vatNumber, 0, 2);
        $month = (int) substr($vatNumber, 2, 2);
        if ($month > 40) {
            $year += 100;
            $month -= 40;
        } elseif ($month > 20) {
            $year -= 100;
            $month -= 20;
        }

        if (checkdate($month, (int) substr($vatNumber, 4, 2), $year)
            && $weightedSum([2, 4, 8, 5, 10, 9, 7, 3, 6]) % 11 % 10 === $check) {
            return true;
        }

        if ($weightedSum([21, 19, 17, 13, 11, 9, 7, 3, 1]) % 10 === $check) {
            return true;
        }

        return (11 - $weightedSum([4, 3, 2, 7, 6, 5, 4, 3, 2]) % 11) % 11 === $check;
    }

    /**
     * Validates a Romanian VAT number.
     *
     * The first digit is never 0. The digits before the check digit are
     * padded to nine and weighted 7, 5, 3, 2, 1, 7, 5, 3, 2; ten times
     * their sum, modulo 11 and 10, is the check digit.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateRoVat(string $vatNumber): bool
    {
        if ($vatNumber[0] === '0') {
            return false;
        }

        $digits = str_pad(substr($vatNumber, 0, -1), 9, '0', STR_PAD_LEFT);

        $sum = 0;
        foreach ([7, 5, 3, 2, 1, 7, 5, 3, 2] as $i => $weight) {
            $sum += $weight * (int) $digits[$i];
        }

        return $sum * 10 % 11 % 10 === (int) substr($vatNumber, -1);
    }

    /**
     * Validates a Spanish VAT number.
     *
     * Residents (a digit first), foreigners (X, Y or Z, read as 0, 1 or 2)
     * and individuals without either (K, L or M) end with the number modulo
     * 23 as a letter. Legal entities end with a Luhn check digit, or the
     * letter at its position in JABCDEFGHI.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateEsVat(string $vatNumber): bool
    {
        $letters = 'TRWAGMYFPDXBNJZSQVHLCKE';
        $first = $vatNumber[0];
        $last = $vatNumber[8];

        if (ctype_digit($first)) {
            return $letters[(int) substr($vatNumber, 0, 8) % 23] === $last;
        }

        if (str_contains('XYZ', $first)) {
            return $letters[(int) (strpos('XYZ', $first) . substr($vatNumber, 1, 7)) % 23] === $last;
        }

        if (str_contains('KLM', $first)) {
            return $letters[(int) substr($vatNumber, 1, 7) % 23] === $last;
        }

        if (! str_contains('ABCDEFGHJNPQRSUVW', $first)) {
            return false;
        }

        $sum = 0;
        for ($i = 1; $i < 8; ++$i) {
            $value = (int) $vatNumber[$i] * ($i % 2 === 1 ? 2 : 1);
            $sum += $value > 9 ? $value - 9 : $value;
        }

        $check = (10 - $sum % 10) % 10;

        return $last === (string) $check || $last === 'JABCDEFGHI'[$check];
    }

    /**
     * Validates an Irish VAT number.
     *
     * The check letter is the seven digits weighted 8 down to 2, plus 9
     * times the position of the second letter, modulo 23, in
     * WABCDEFGHIJKLMNOPQRSTUV. Old style numbers are read as 0, the five
     * digits after the second character, and the first digit.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateIeVat(string $vatNumber): bool
    {
        $alphabet = 'WABCDEFGHIJKLMNOPQRSTUV';

        if (ctype_digit(substr($vatNumber, 0, 7))) {
            $digits = substr($vatNumber, 0, 7);
            $secondLetter = substr($vatNumber, 8);
        } else {
            $digits = '0' . substr($vatNumber, 2, 5) . $vatNumber[0];
            $secondLetter = '';
        }

        $sum = $secondLetter === '' ? 0 : 9 * strpos($alphabet, $secondLetter);
        for ($i = 0; $i < 7; ++$i) {
            $sum += (8 - $i) * (int) $digits[$i];
        }

        return $alphabet[$sum % 23] === $vatNumber[7];
    }

    /**
     * Validates a UK VAT number.
     *
     * Government departments are GD000 to GD499 and health authorities
     * HA500 to HA999. Other numbers weighted 8, 7, 6, 5, 4, 3, 2, 10, 1 sum
     * to 0 modulo 97, or from 100 onwards also to 42 or 55.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateGbVat(string $vatNumber): bool
    {
        if (strlen($vatNumber) === 5) {
            $number = (int) substr($vatNumber, 2);

            return str_starts_with($vatNumber, 'GD') ? $number < 500 : $number >= 500;
        }

        $sum = 0;
        foreach ([8, 7, 6, 5, 4, 3, 2, 10, 1] as $i => $weight) {
            $sum += $weight * (int) $vatNumber[$i];
        }

        if ((int) substr($vatNumber, 0, 3) >= 100) {
            return in_array($sum % 97, [0, 42, 55], true);
        }

        return $sum % 97 === 0;
    }

    /**
     * Validates a Swiss VAT number.
     *
     * The last digit of the UID is 11 minus the first eight weighted 5, 4,
     * 3, 2, 7, 6, 5, 4, modulo 11; 10 is never issued. The old six-digit
     * numbers have no check digit.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateChVat(string $vatNumber): bool
    {
        if ($vatNumber[0] !== 'E') {
            return true;
        }

        $sum = 0;
        foreach ([5, 4, 3, 2, 7, 6, 5, 4] as $i => $weight) {
            $sum += $weight * (int) $vatNumber[$i + 1];
        }

        return (11 - $sum % 11) % 11 === (int) $vatNumber[9];
    }
}
