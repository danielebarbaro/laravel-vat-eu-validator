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
            $result = self::luhnCheck($number);

            return $result % 10 == 0;
        }

        if ($validate_rule && $country === 'HU') {
            return $this->validateHuVat($number);
        }

        if ($validate_rule && $country === 'FR') {
            return $this->validateFrVat($number);
        }

        if ($validate_rule && $country === 'BG') {
            return $this->validateBgVat($number);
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
     * Only numeric keys carry a checksum; alphanumeric ones are already
     * constrained by the format pattern.
     *
     * @param string $vatNumber
     * @return bool
     */
    private function validateFrVat(string $vatNumber): bool
    {
        $key = substr($vatNumber, 0, 2);

        if (! ctype_digit($key)) {
            return true;
        }

        $siren = (int) substr($vatNumber, 2, 9);

        return (int) $key === (12 + 3 * ($siren % 97)) % 97;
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
}
