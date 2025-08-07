<?php

namespace App\ValidatorConstraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

class NotOnlySymbolValidator extends ConstraintValidator
{

    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof NotOnlySymbol)
            throw new UnexpectedTypeException($constraint, NotOnlySymbol::class);
        if (null === $value || '' === $value) return;

        $valueNotWhitespace = preg_replace("/\s+/", '', $value);
        $regex = '/[a-zA-Z0-9]+/u';
        if (!is_string($value) || !preg_match($regex, $valueNotWhitespace)) {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}
