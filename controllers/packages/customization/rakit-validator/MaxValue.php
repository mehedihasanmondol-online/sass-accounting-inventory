<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/28/2021
 * Time: 2:04 PM
 */

namespace CustomizeRules;


use Rakit\Validation\Rule;

class MaxValue extends Rule
{
    /** @var string */
    protected $message = "The :attribute maximum :max_value";

    /** @var array */
    protected $fillableParams = ['max_value'];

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

        $conditional_value = $this->parameter('max_value');

        if ($value > $conditional_value) {
            $result = false;
        }

        return $result;
    }
}