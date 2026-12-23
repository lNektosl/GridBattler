<?php
declare(strict_types=1);

namespace App\Model\Enum;

enum GameStatus: string
{
    case InProgress = 'inProgress';
    case Win = "win";
    case Draw = 'draw';
}