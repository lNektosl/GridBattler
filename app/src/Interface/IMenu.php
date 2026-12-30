<?php
declare(strict_types=1);

namespace App\Interface;

interface IMenu
{
    public function loadContent(): array;
    public function returnCommands(): array;
    public function returnCommandsWithAgs(): array;
    public function processCommand(string $command): ?string;

}