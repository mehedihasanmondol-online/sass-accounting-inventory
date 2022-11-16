<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/28/2021
 * Time: 2:04 PM
 */

namespace CustomizeRules;


use Rakit\Validation\Rule;

class MinValue extends Rule
{
    /** @var string */
    protected $message = "The :attribute maximum :min_value";

    /** @var array */
    protected $fillableParams = ['min_value'];

    /**
     * Check the $value is valid
     *
     * @param mixed $value
     * @return bool
     */

    public function check($value): bool
    {
        $result = true;
        $this->requireParameters($this->fillableParams);

        $conditional_value = $this->parameter('min_value');

        if ($value < $conditional_value) {
            $result = false;
        }

        return $result;
    }
}