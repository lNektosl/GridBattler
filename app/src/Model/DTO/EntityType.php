<?php
declare(strict_types=1);

namespace App\Model\DTO;

enum EntityType:string{
    case Bullet = "bullet";
    case Player = "player";
}