<?php

declare(strict_types=1);

namespace App\Simulator;

use App\Model\Entity\Bullet;
use App\Model\DTO\ActionDTO;
use App\Model\DTO\EntityDTO;
use App\Model\DTO\EntityType;
use App\Model\Action;
use App\Model\Entity\Entity;
use App\Model\Entity\Player;
use App\Model\Tile;

class Simulator
{
    private Bullet $bullets;
    private ?ActionDTO $p1Action;
    private ?ActionDTO $p2Action;
    private array $grid;

    public function __construct(array $grid)
    {
        $this->grid = $grid;
    }

    public function simulate(array $p1Actions, array $p2Actions): ?array
    {
        $result = [];
        if (count($p1Actions) !== count($p2Actions)) {
            return $result;
        }
        for ($i = 0; $i < count($p1Actions); $i++) {
            $this->p1Action = $this->processAction($p1Actions[$i], 1);
            $this->p2Action = $this->processAction($p2Actions[$i], 2);


            if ($this->p1Action === null || $this->p2Action === null) {
                continue;
            }
            if ($this->p1Action->to === $this->p2Action->to) {
                $this->p1Action->destroyed = true;
                $this->p2Action->destroyed = true;
            }
            $result[] = [
                $this->p1Action,
                $this->p2Action
            ];
            if ($this->p1Action->destroyed || $this->p2Action->destroyed) {
                break;
            }
        }
        return $result;
    }

    private function wait(Action $action, int $playerNum): ActionDTO
    {
        $player = $action->getPlayer();
        $cor = [$player->getX(), $player->getY()];
        return $this->buildActionDTOFromPlayer($player, $playerNum, $cor, $cor, false);
    }

    private function movePlayer(Action $action, int $playerNum): ActionDTO
    {
        $player = $action->getPlayer();
        $inX = $player->getX();
        $inY = $player->getY();
        $curX = $player->getX();
        $curY = $player->getY();
        $currentTile = $this->grid[$curX][$curY];
        $direction = $action->getDirection();
        if ($direction === null) {
            throw new \Exception("no direction given");
        }
        $direction = strtolower($direction);

        switch ($direction) {
            case "u":
                $curX--;
                break;
            case "d":
                $curX++;
                break;
            case "l":
                $curY--;
                break;
            case "r":
                $curY++;
                break;
            default:
                throw new \Exception("Unknown direction");
        }
        if (
            !isset($this->grid[$curX]) ||
            !isset($this->grid[$curX][$curY])
        ) {
            return $this->wait($action, $playerNum);
        }
        $nextTile = $this->grid[$curX][$curY];
        if ($nextTile->isOccupied()) {
            $occupants = $nextTile->getOccupants();
            foreach ($occupants as $occupant) {
                if ($occupant instanceof Cover) {
                    return $this->wait($action, $playerNum);
                }
                if ($occupant instanceof Bullet) {
                    $player->setXY($curX, $curY);
                    $currentTile->clearOccupant();
                    $player->__collision();
                    $occupant->__collision();
                    return $this->buildActionDTOFromPlayer($player, $playerNum, [$inX, $inY], [$curX, $curY], true);
                }
                #todo player collision!!!!
            }
        }
        $player->setXY($curX, $curY);
        $currentTile->clearOccupant();
        $nextTile->setOccupant($player);
        return $this->buildActionDTOFromPlayer($player, $playerNum, [$inX, $inY], [$curX, $curY], false);
    }

    private function buildActionDTOFromPlayer(Player $player, int $playerNum, array $from, array $to, bool $destroyed): ActionDTO
    {

        $entity = new EntityDTO(
            $player->getName(),
            EntityType::Player->value,
            $playerNum
        );
        return new ActionDTO(
            $entity,
            $from,
            $to,
            $destroyed
        );
    }

    private function processAction(Action $action, int $playerNum): ?ActionDTO
    {
        switch ($action->getCommandName()) {
            case "wait":
                return $this->wait($action, $playerNum);
            case "move":
                return $this->movePlayer($action, $playerNum);
            default:
                return null;
        }
    }

    public function getGrid(): array
    {
        return $this->grid;
    }
}
