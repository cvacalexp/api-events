<?php

namespace App\ValidatorConstraints;

use Experteam\ApiRedisBundle\Service\RedisClient\RedisClientInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

class RedisForeignIdValidator extends ConstraintValidator
{
    private $redisClient;

    public function __construct(RedisClientInterface $redisClient)
    {
        $this->redisClient = $redisClient;
    }

    public function validate($value, Constraint $constraint)
    {
        if (!$constraint instanceof RedisForeignId)
            throw new UnexpectedTypeException($constraint, RedisForeignId::class);
        if (null === $value || '' === $value) return;

        
        $result = $this->redisClient->hget($constraint->key, $value);
        if (!isset($result)) {
            $this->context->buildViolation($constraint->message)
            ->setParameter('{{value}}', $value)
            ->addViolation();
        }
    }
}
