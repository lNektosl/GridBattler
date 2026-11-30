<?php

declare(strict_types=1);

namespace App\Managers;

use App\Factory\EntityFactory;
use App\Services\GridService;
use App\Model\Entity\Player;
use App\Model\Action;

class GameManager
{
    private Player $p1;
    private Player $p2;
    private GridService $gridService;
    private EntityFactory $factory;

    public function __construct(GridService $gridService, EntityFactory $factory)
    {
        $this->gridService = $gridService;
        $this->factory = $factory;
    }

    public function startGame(string $p1Name, string $p2Name): array
    {
        $this->p1 = $this->factory->CreatePlayer($p1Name);
        $this->p2 = $this->factory->CreatePlayer($p2Name);
        $grid = $this->gridService->createNewGrid(6, 6);
        $this->gridService->placePlayers($grid, $this->p1, $this->p2);
        return $grid;
    }

    public function processComands(array $data): void
    {
        $commands = $data['commands'] ?? [];

        $p1Actions = [];
        $p2Actions = [];

        foreach ($commands as $command) {
            $player = match ($command['player']) {
                'player 1' => $this->p1,
                'player 2' => $this->p2,
                default => throw new \InvalidArgumentException('Unknown player')
            };

            $action = Action::constructFromArray($command, $player);

            if ($player === $this->p1) {
                $p1Actions[] = $action;
            } else {
                $p2Actions[] = $action;
            }
        }
    }
}
