<?php

declare(strict_types=1);

namespace App\Managers;

use App\Factory\EntityFactory;
use App\Services\GridService;
use App\Model\Entity\Player;
use App\Model\Action;
use App\Simulator\Simulator;

class GameManager
{
    private Player $p1;
    private Player $p2;
    private GridService $gridService;
    private Simulator $simulator;

    public function __construct(GridService $gridService)
    {
        $this->gridService = $gridService;
    }

    public function startGame(string $p1Name, string $p2Name): array
    {
        $this->p1 = new Player($p1Name);
        $this->p2 = new Player($p2Name);
        $grid = $this->gridService->createNewGrid(6, 6);
        $this->gridService->placePlayers($grid, $this->p1, $this->p2);
        $this->simulator = new Simulator($grid);
        $this->saveGameState();
        return $grid;
    }

    public function processComands(array $data): array
    {
        $result = [];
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
        $result = $this->simulator->simulate($p1Actions, $p2Actions);
        $this->SaveGameState();
        return $result;
    }

    private function saveGameState(): void
    {
        $_SESSION['game'] = [
            'grid' => $this->gridService->gridToArray(
                $this->simulator->getGrid()
            ),
            'p1Id' => $this->p1->getId(),
            'p2Id' => $this->p2->getId()
        ];
    }
}
