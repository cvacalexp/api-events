<?php

namespace App\ValidatorConstraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class RedisForeignId extends Constraint
{
    public $message = '';

    public $key = '';
}
