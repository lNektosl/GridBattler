<?php
declare(strict_types=1);

namespace App\Model\Enum;

enum EntityType:string{
    case Bullet = "bullet";
    case Player = "player";
}