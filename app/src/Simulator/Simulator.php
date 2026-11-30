<?php

declare(strict_types=1);

namespace App\Simulator;

use App\Model\Entity\Bullet;
use App\Model\DTO\ActionDTO;
use App\Model\DTO\EntityDTO;
use App\Model\DTO\EntityType;
use App\Model\Action;
use App\Model\Entity\Player;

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
        }
        return $result;
    }

    private function wait(Action $action,int $playerNum): ActionDTO
    {
        $player = $action->getPlayer();
        $entity = new EntityDTO(
            $player->getName(),
            EntityType::Player->value,
            $playerNum
        );
        return new ActionDTO(
            $entity,
            [$player->getX(), $player->getY()],
            [$player->getX(), $player->getY()],
            false
        );
    }

    private function processAction(Action $action, int $playerNum): ?ActionDTO
    {
        switch ($action->getCommandName()) {
            case "wait":
                return $this->wait($action, $playerNum);
            default:
                return null;
        }
    }

    public function getGrid(): array
    {
        return $this->grid;
    }
}
