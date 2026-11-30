<?php
declare(strict_types=1);
namespace App\Model\DTO;
use App\Model\Entity\Entity;

class ActionDTO{
    public Entity $target;
    public array $from;
    public array $to;
    public bool $destroyed;
    public function __construct(Entity $target, array $from, array $to, bool $destroyed)
    {
        $this->$target = $target;
        $this->$from = $from;
        $this->$to = $to;
        $this->$destroyed = $destroyed;
    }
}