<?php
/**
 * Copyright © Lyra Network and contributors.
 *
 * @author    Lyra Network (https://www.lyra.com/)
 * @copyright Lyra Network and contributors
 * @license   See COPYING.md for license details.
 */

namespace Lyranetwork\Payzen\Sdk\Form;

/**
 * Class representing a currency, used for converting alpha/numeric ISO codes and float/integer amounts.
 */
class Currency
{
    private $alpha3;
    private $num;
    private $decimals;

    /**
     * @param string $alpha3
     * @param string $num
     * @param int $decimals
     */
    public function __construct($alpha3, $num, $decimals = 2)
    {
        $this->alpha3 = $alpha3;
        $this->num = $num;
        $this->decimals = $decimals;
    }

    /**
     * @param float|int|string $float
     * @return int|false
     */
    public function convertAmountToInteger($float)
    {
        $coef = 10 ** $this->decimals;

        if (is_string($float)) {
            $float = str_replace(',', '.', trim($float));
        }

        if (! is_numeric($float)) {
            return false;
        }

        $amount = ((float) $float) * $coef;

        return (int) (string) $amount;
    }

    /**
     * @param int $integer
     * @return float|int
     */
    public function convertAmountToFloat($integer)
    {
        $coef = 10 ** $this->decimals;

        return ((float) $integer) / $coef;
    }

    /**
     * @return string
     */
    public function getAlpha3()
    {
        return $this->alpha3;
    }

    /**
     * @return string
     */
    public function getNum()
    {
        return $this->num;
    }

    /**
     * @return int
     */
    public function getDecimals()
    {
        return $this->decimals;
    }
}
