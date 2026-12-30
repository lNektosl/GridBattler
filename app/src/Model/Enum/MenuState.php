<?php

namespace App\Model\Enum;

enum MenuState: string
{
    case MAIN = '/';
    case PROFILE = '/profile';
    case SETTINGS = '/settings';
    case GAME = '/game';
}