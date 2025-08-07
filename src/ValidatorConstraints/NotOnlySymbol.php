<?php

namespace App\ValidatorConstraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class NotOnlySymbol extends Constraint
{
    public $message = 'The value cannot contain only symbols';
}
