<!DOCTYPE html>
<html lang="en">

<?php

use App\Model\Entity\Player;
use App\Model\Entity\Cover;
use App\Model\Entity\Bullet;

$players = [];
$covers = [];
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/terminal.css">
</head>

<body>
    <main class="container-fluid py-3">

        <div class="card bg-transparent panel mb-3">
            <div class="card-body">
                <div class="row align-items-center">

                    <aside class="col-6 col-md-3 order-2 order-md-1">
                        <ul class="list-unstyled mb-0">
                            <li><code>up</code> move up</li>
                            <li><code>down</code> move down</li>
                            <li><code>left</code> move left</li>
                            <li><code>right</code> move right</li>
                            <li><code>shoot XY</code> shoot</li>
                            <li><code>wait</code> skip</li>
                        </ul>
                    </aside>

                    <div class="col-12 col-md-6 order-1 order-md-2 mb-3 mb-md-0">
                        <table class="game-grid mx-auto text-center" id="gameTable">
                            <thead>
                                <tr>
                                    <th></th>
                                    <?php for ($x = 1; $x <= count($grid); $x++): ?>
                                        <th><?= $x ?></th>
                                    <?php endfor; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($y = 0; $y < count($grid[0]); $y++): ?>
                                    <tr>
                                        <th><?= chr(65 + $y) ?></th>

                                        <?php for ($x = 0; $x < count($grid); $x++): ?>
                                            <?php $occupant = $grid[$x][$y]->getOccupants()[0] ?? null; ?>

                                            <td class="tile <?= $occupant instanceof Cover ? 'cover' : '' ?>" <?= $occupant instanceof Bullet ? 'style="color: yellow;"' : '' ?>>
                                                <?php if ($occupant instanceof Player): ?>
                                                    <?php
                                                    $players[] = [
                                                        'x' => $occupant->getX(),
                                                        'y' => $occupant->getY(),
                                                        'playerNum' => $occupant->getPlayerNum()
                                                    ];
                                                    ?>
                                                    @
                                                <?php elseif ($occupant instanceof Cover): ?>
                                                    #
                                                <?php elseif ($occupant instanceof Bullet): ?>
                                                    +
                                                <?php else: ?>
                                                    ~
                                                <?php endif; ?>
                                            </td>
                                        <?php endfor; ?>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>

                    <aside class="col-6 col-md-3 order-3 text-right">
                        <ul class="list-unstyled mb-0">
                            <li><code>help</code> show commands</li>
                            <li><code>clear</code> clear output</li>
                            <li><code>newgame</code> start new game</li>
                        </ul>
                    </aside>

                </div>
            </div>
        </div>

        <div class="card bg-transparent panel output-box mb-3">
            <div class="output h-100 overflow-auto p-2" id="output"></div>
        </div>

        <div id="CommandInput" class="input-group panel rounded p-2">
            <input class="form-control command-input" name="command" id="command" placeholder="Enter command"
                autocomplete="off">
            <div class="input-group-append">
                <button class="btn btn-accent text-uppercase" id="submit">Submit</button>
            </div>
        </div>

    </main>

    <script>
        const players = <?= json_encode($players) ?>;
        const covers = <?= json_encode($covers) ?>;
        let gameStatus = <?= json_encode($gameStatus) ?>;
        const username = <?= json_encode($_SESSION['username'] ?? null, JSON_HEX_TAG) ?>;
    </script>

    <script src="/js/config.js"></script>
    <script src="/js/common.js"></script>
    <script src="/js/parser.js"></script>
    <script src="/js/state.js"></script>
    <script src="/js/messages.js"></script>
    <script src="/js/history.js"></script>
    <script src="/js/board.js"></script>
    <script src="/js/render.js"></script>
    <script src="/js/simulation.js"></script>
    <script src="/js/api.js"></script>
    <script src="/js/commands.js"></script>
    <script src="/js/main.js"></script>
</body>

</html>