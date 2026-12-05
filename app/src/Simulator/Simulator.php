<?php

declare(strict_types=1);

namespace App\Simulator;

use App\Model\Entity\Bullet;
use App\Model\DTO\ActionDTO;
use App\Model\DTO\EntityDTO;
use App\Model\DTO\EntityType;
use App\Model\Action;
use App\Model\Entity\Cover;
use App\Model\Entity\Entity;
use App\Model\Entity\Player;
use App\Model\Tile;

class Simulator
{
    private Bullet $bullets;
    private Player $player1;
    private Player $player2;
    private array $grid;

    public function __construct(array $grid, Player $player1, Player $player2)
    {
        $this->grid = $grid;
        $this->player1 = $player1;
        $this->player2 = $player2;
    }

    public function simulate(array $p1Actions, array $p2Actions): ?array
    {
        $result = [];
        if (count($p1Actions) !== count($p2Actions)) {
            return $result;
        }
        for ($i = 0; $i < count($p1Actions); $i++) {
            $fromP1 = $this->player1->getCoordinate();
            $fromP2 = $this->player2->getCoordinate();
            $this->calculateEndCoordinates($p1Actions[$i]);
            $this->calculateEndCoordinates($p2Actions[$i]);

            $this->validateAction($p1Actions[$i]);
            $this->validateAction($p2Actions[$i]);

            $this->executeAction($p1Actions[$i]);
            $this->executeAction($p2Actions[$i]);

            $this->checkCollision($this->player1);
            $this->checkCollision($this->player2);

            $p1Action = $this->buildActionDTOFromPlayer($this->player1, 1, $fromP1);
            $p2Action = $this->buildActionDTOFromPlayer($this->player2, 2, $fromP2);

            $result[] = [
                $p1Action,
                $p2Action
            ];

            if ($this->player1->isDestroyed() || $this->player2->isDestroyed()) {
                break;
            }
        }
        return $result;
    }

    private function calculateEndCoordinates(Action $action): void
    {
        $player = $action->getPlayer();

        $player->setEndXY($player->getX(), $player->getY());

        if ($action->getCommandName() === "move") {
            $direction = strtolower($action->getDirection());
            $player->attemptToMove($direction);
        }
    }

    private function validateAction(Action $action): void
    {
        $player = $action->getPlayer();

        if (
            !isset($this->grid[$player->getEndX()]) ||
            !isset($this->grid[$player->getEndX()][$player->getEndY()])
        ) {
            $player->declineMove();
            return;
        }

        $nextTile = $this->grid[$player->getEndX()][$player->getEndY()];
        $occupants = $nextTile->getOccupants();
        foreach ($occupants as $occupant) {
            if ($occupant instanceof Cover) {
                $player->declineMove();
                return;
            }
        }
    }

    private function executeAction(Action $action): void
    {
        switch ($action->getCommandName()) {
            case "wait":
                break;
            case "move":
                $this->movePlayer($action);
                break;
            default:
                return;
        }

    }

    private function checkCollision(Player $player): void
    {
        $tile = $this->grid[$player->getX()][$player->getY()];

        foreach ($tile->getOccupants() as $occupant) {
            if ($occupant === $player) {
                continue;
            }

            if ($occupant instanceof Bullet) {
                $player->__collision();
                $occupant->__collision();
            }

            if ($occupant instanceof Player) {
                $player->__collision();
                $occupant->__collision();
            }
        }
    }


    private function movePlayer(Action $action): void
    {
        $player = $action->getPlayer();
        $tile = $this->grid[$player->getX()][$player->getY()];
        $nextTile = $this->grid[$player->getEndX()][$player->getEndY()];
        $player->acceptMove();
        $tile->clearOccupant([$player]);
        $nextTile->addOccupant($player);
    }

    private function buildActionDTOFromPlayer(Player $player, int $playerNum, array $from): ActionDTO
    {

        $entity = new EntityDTO(
            $player->getName(),
            EntityType::Player->value,
            $playerNum
        );
        return new ActionDTO(
            $entity,
            $from,
            $player->getCoordinate(),
            $player->isDestroyed(),
        );
    }

    public function getGrid(): array
    {
        return $this->grid;
    }
}
