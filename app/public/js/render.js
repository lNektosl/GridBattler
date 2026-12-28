async function renderResult(data) {
    events = data.actions.flat();

    for (let i = 0; i < events.length; i++) {
        const e = events[i];
        const type = e.target.type;


        if (type == 'player') {
            renderPlayers(e);
        }
        if (type == 'bullet') {
            renderBullets(e);
        }
        await sleep(500);
    }
    removeDestroyed();
}
function renderPlayers(e) {
    const playerNum = e.target.playerNum;
    const from = e.from;
    const to = e.to;
    const destroyed = e.destroyed;

    clearTile(from[0], from[1]);

    if (!destroyed) {
        movePlayer(to[0], to[1], playerNum);

        finalPositions.players[playerNum] = {
            x: to[0],
            y: to[1]
        };
    } else {
        delete finalPositions.players[playerNum];
    }
}

function renderBullets(e) {
    const from = e.from;
    const to = e.to;
    const destroyed = e.destroyed;

    clearTile(from[0], from[1]);

    if (!destroyed) {
        moveBullet(to[0], to[1]);

        finalPositions.bullets[e.target.id] = {
            x: to[0],
            y: to[1]
        };
    } else {
        delete finalPositions.bullets[e.target.id];
    }
}

function renderFinalPositions(data) {
    if (data?.winner || data?.tie) {
        endGame(data);
        return;
    }
    for (let y = 0; y < table.rows.length - 1; y++) {
        for (let x = 0; x < table.rows[0].cells.length - 1; x++) {

            const cell = table.rows[y + 1].cells[x + 1];

            if (cell.classList.contains('cover')) {
                continue;
            }

            clearTile(x, y);
        }
    }

    for (const [num, pos] of Object.entries(finalPositions.players)) {
        movePlayer(pos.x, pos.y, Number(num));
    }

    for (const bullet of Object.values(finalPositions.bullets)) {
        moveBullet(bullet.x, bullet.y);
    }
}

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

async function endGame(data) {
    isGameOn = false;
    if (data.winner) {
        addMessage(`Winner - ${data.winner.name}`, SUCCESS);
    } else {
        addMessage('Draw!', INFO);
    }
    await blockField();
}


async function blockField() {
    for (let i = 1; i < table.rows.length; i++) {
        for (let j = 1; j < table.rows[i].cells.length; j++) {
            const cell = table.rows[i].cells[j];
            cell.textContent = '#';
            cell.classList.add('cover');
            await sleep(30);
        }
    }
}

function renderBoard(cells) {
    for (const { x, y, type, playerNum } of cells) {
        const cell = table.rows[y + 1].cells[x + 1];

        cell.classList.remove('cover');
        clearTile(x, y);

        if (type === 'player') {
            movePlayer(x, y, playerNum);
        } else if (type === 'cover') {
            cell.textContent = '#';
            cell.style.color = '';
            cell.classList.add('cover');
        }
    }
}