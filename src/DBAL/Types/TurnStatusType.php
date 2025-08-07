<?php

namespace App\DBAL\Types;

use Fresh\DoctrineEnumBundle\DBAL\Types\AbstractEnumType;

final class TurnStatusType extends AbstractEnumType
{
    public const STARTED = 'started';
    public const REANNOUNCED  = 'reannounced';
    public const RECALLED  = 'recalled';
    public const FINISHED  = 'finished';
    public const CANCELED  = 'canceled';
    public const DELEGATION  = 'delegation';



    protected static $choices = [
        self::STARTED => 'Started',
        self::REANNOUNCED => 'Reannounced',
        self::RECALLED => 'Recalled',
        self::FINISHED => 'Finished',
        self::CANCELED => 'Canceled',
        self::DELEGATION => 'delegation',
    ];
}








