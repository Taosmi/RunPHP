<?php

namespace runPHP\plugins;

/**
 * A SQL condition: an operator and the value to compare with. The value is kept
 * apart from the SQL, so it can be sent to the database as a placeholder.
 */
class Condition {

    /**
     * @var string  A SQL operator.
     */
    public $operator;

    /**
     * @var mixed  A value to compare.
     */
    public $value;


    /**
     * @param string  $operator  A SQL operator.
     * @param mixed   $value     A value to compare.
     */
    public function __construct ($operator, $value) {
        $this->operator = $operator;
        $this->value = $value;
    }
}
