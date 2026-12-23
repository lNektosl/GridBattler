<?php

declare(strict_types=1);

namespace App\Managers;

use App\Model\DTO\EntityDTO;
use App\Model\Enum\EntityType;
use App\Services\GridService;
use App\Model\Entity\Player;
use App\Model\Action;
use App\Model\Entity\Bullet;
use App\Simulator\Simulator;
use App\Model\DTO\GameAnswerDTO;
use RuntimeException;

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
        if (isset($_SESSION['game'])) {
            $this->recoverGame();
            return $this->simulator->getGrid();
        }
        $this->p1 = new Player($p1Name, 1);
        $this->p2 = new Player($p2Name, 2);
        $bullets = [];
        $grid = $this->gridService->createNewGrid(6, 6);
        $this->gridService->placePlayers($grid, $this->p1, $this->p2);
        $this->simulator = new Simulator($grid, $this->p1, $this->p2, $bullets);
        $this->saveGameState();
        return $grid;
    }

    public function processComands(array $data): GameAnswerDTO
    {
        $this->recoverGame();
        $result = [];
        $commands = $data['commands'] ?? [];
        $tie = false;
        $winner = null;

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

        if ($this->p1->isDestroyed() && $this->p2->isDestroyed()) {
            $tie = true;
        } elseif ($this->p1->isDestroyed()) {
            $winner = new EntityDTO(
                $this->p2->getName(),
                EntityType::Player->value,
                2
            );
        } elseif ($this->p2->isDestroyed()) {
            $winner = new EntityDTO(
                $this->p1->getName(),
                EntityType::Player->value,
                1
            );
        }

        return new GameAnswerDTO($result, $winner, $tie);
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

    private function recoverGame(): void
    {
        $game = $_SESSION['game'];
        $grid = $this->gridService->gridFromArray($game['grid']);

        
        $playerHolder = null;
        $playerHolder2 = null;
        $bullets = [];

        foreach ($grid as $row) {
            foreach ($row as $tile) {
                $occupant = $tile->getOccupants()[0] ?? null;

                if ($occupant instanceof Bullet) {
                    $bullets[] = $occupant;
                    continue;
                }

                if (!$occupant instanceof Player) {
                    continue;
                }

                if ($occupant->getId() === $game['p1Id']) {
                    $playerHolder = $occupant;
                }

                if ($occupant->getId() === $game['p2Id']) {
                    $playerHolder2 = $occupant;
                }
            }
        }
        if ($playerHolder === null || $playerHolder2 === null) {
            throw new RuntimeException("No Players?");
        }

        $this->p1 = $playerHolder;
        $this->p2 = $playerHolder2;


        $this->simulator = new Simulator($grid, $this->p1, $this->p2, $bullets);
    }
}
