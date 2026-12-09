const table = document.getElementById('gameTable');

let p2 = table.rows[players[0].y + 1].cells[players[0].x + 1];
let p1 = table.rows[players[1].y + 1].cells[players[1].x + 1];

let historyIndex = -1;
let events = [];
let simulationInterval;

const commandHistory = [];
const allCommands = [];
const MAX_HISTORY = 10;
const PLAYER1 = 'player 1';
const PLAYER2 = 'player 2';
const P1COLOR = 'red';
const P2COLOR = 'green';

const ERROR = "error";
const INFO = "info";
const SUCCESS = "success";
const COMMANDS_LIMMIT = 5;
const destroyedArray = [];

p1.style.color = P1COLOR;
p2.style.color = P2COLOR;

const commandLabel = document.getElementById('commandLabel');
const commandInput = document.getElementById('command');
const output_container = document.getElementById('output')
const button = document.getElementById('submit');
let activePlayer = PLAYER1;

let commandEntered = 0;

for (const cover of covers) {
    const x = cover.x + 1;
    const y = cover.y + 1;
    table.rows[y].cells[x].classList.add('cover');
}

button.addEventListener('click', () => {
    addCommand();
});

commandInput.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        event.preventDefault();
        addCommand();
    }
});

commandInput.addEventListener('keydown', navigateCommandHistory);

function addCommand() {
    const command = commandInput.value.trim();

    if (command === '') {
        addMessage('Please enter a command before submitting.', ERROR);
        return;
    }

    commandInput.value = '';
    const parsedCommand = validateCommand(command);

    if (!parsedCommand) {
        return;
    }
    updateCommandHistory(command);
    const json = executeCommand(parsedCommand.commandName, parsedCommand.args);
    if (!json) {
        return;
    }
    commandEntered++;
    allCommands.push(json);
    addMessage("Command accepted.", SUCCESS);
    addMessage(`Commands left ${COMMANDS_LIMMIT - commandEntered}`, INFO);
    if (commandEntered === COMMANDS_LIMMIT) {
        commandEntered = 0;
        if (activePlayer === PLAYER1) {
            activePlayer = PLAYER2;
            addMessage("Player 2's turn", INFO);
        } else {
            activePlayer = PLAYER1;
            addMessage("Player 1's turn", INFO);
            sendCommandsToServer(allCommands);
        }
    }
}

function validateCommand(command) {
    const match = command.match(/^([^()]+)\(([^()]*)\)$/);

    if (!match) {
        addMessage('Invalid command format.', INFO);
        addMessage("For additional help enter - help()", INFO);
        return null;
    }

    let commandName = match[1].trim().toLowerCase();
    const argsString = match[2].trim();

    const args = argsString
        ? argsString.split(',').map(arg => arg.trim())
        : [];

    return { commandName, args };
}

function executeCommand(commandName, args) {
    switch (commandName) {
        case 'move': {
            if (args.length !== 1) {
                addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
                return;
            }
            const direction = args[0].toLowerCase();
            if (direction !== 'u' && direction !== 'l' && direction !== 'r' && direction !== 'd') {
                addMessage(`Invalid move argument: ${args[0]}`, ERROR);
                return;
            }
            return createJSON(commandName, [direction]);
        }
        case 'shoot': {
            if (args.length !== 2) {
                addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
                return;
            }
            let x;
            let y;
            for (let i = 0; i < args.length; i++) {
                if (/^[a-zA-Z]$/.test(args[i])) {
                    x = args[i].toUpperCase().charCodeAt(0) - 65;
                } else if (/^\d+$/.test(args[i])) {
                    y = parseInt(args[i], 10) - 1;
                } else {
                    addMessage(`Invalid shoot argument: ${args[i]}`, ERROR);
                    return;
                }
            }
            if (x === undefined || y === undefined) {
                addMessage(`X or Y undefiend`, ERROR);
                return;
            }
            if (x < 0 || x >= table.rows.length - 1 || y < 0 || y >= table.rows[0].cells.length - 1) {
                addMessage('Shoot coordinates out of bounds:', ERROR);
                return;
            }
            return createJSON(commandName, [x, y]);
        }
        case 'wait': {
            if (args.length !== 0) {
                addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
                return;
            }
            return createJSON(commandName, []);
        }
        case 'help': {
            if (args.length !== 0) {
                addMessage(`Invalid number of arguments for command: ${commandName}`, ERROR);
                return;
            }
            addMessage('Available commands:', INFO);
            addMessage('move(direction) - Move in the specified direction (u, l, r, d)', INFO);
            addMessage('shoot(x, y) - Shoot at the specified coordinates (e.g., shoot(A, 1))', INFO);
            addMessage('wait() - Wait for the next turn', INFO);
            addMessage('help() - Show this help message', INFO);
            return null;
        }
        default:
            addMessage(`Unknown command: ${commandName}`, ERROR);
    }
}

function createJSON(commandName, args) {
    const json = {
        player: activePlayer,
        commandName: commandName,
        direction: args.length === 1 ? args[0] : null,
        target: args.length === 2 ? { x: args[0], y: args[1] } : null
    };
    return json;
}

function updateCommandHistory(command) {
    const index = commandHistory.indexOf(command);

    if (index !== -1) {
        commandHistory.splice(index, 1);
    }

    commandHistory.push(command);

    if (commandHistory.length > MAX_HISTORY) {
        commandHistory.shift();
    }

    historyIndex = -1;
}

function navigateCommandHistory(event) {
    if (event.key === 'ArrowUp') {
        event.preventDefault();

        if (commandHistory.length === 0) return;

        if (historyIndex === -1) {
            historyIndex = commandHistory.length - 1;
        } else if (historyIndex > 0) {
            historyIndex--;
        }

        commandInput.value = commandHistory[historyIndex];
    }

    if (event.key === 'ArrowDown') {
        event.preventDefault();

        if (historyIndex === -1) return;

        if (historyIndex < commandHistory.length - 1) {
            historyIndex++;
            commandInput.value = commandHistory[historyIndex];
        } else {
            historyIndex = -1;
            commandInput.value = '';
        }
    }
}

async function sendCommandsToServer(commands) {
    const simulationMessage = startSimulation();
    try {
        const response = await fetch('/api/commands', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                commands: commands
            })
        });
        const text = await response.text();

        console.log("Actual output:", text);

        let data;

        try {
            data = JSON.parse(text);
        } catch (error) {
            console.error("Invalid JSON response from server:", text);
            return;
        }

        if (!response.ok) {
            throw new Error(data.message);
        }
        commands.length = 0;
        await renderResult(data);
    } catch (error) {
        console.error('Error sending commands:', error);
    }
    finally {
        stopSimulation(simulationMessage);
    }
}

async function renderResult(data) {
    events = data.actions.flat();



    for (let i = 0; i < events.length; i++) {
        const e = events[i];
        const nextEvent = events[i + 1];
        const type = e.target.type;


        if (type == 'player') {
            renderPlayers(e);
        }
        if (type == 'bullet') {
            renderBullets(e);
        }
        if (
            (e.target.type === 'player' && e.target.playerNum === 2) ||
            (nextEvent && nextEvent.target.type === 'player' && nextEvent.target.playerNum === 1)
        ) {
            await sleep(1000);
        }

        if (data.winner) {
            console.log(data.winner);
        }

        if (data.tie) {
            console.log("Draw!");
        }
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
    }
    if (destroyed) {
        {
            destroyedArray.push({ x: from[0], y: from[1] });
        }
    }
}

function renderBullets(e) {
    const from = e.from;
    const to = e.to;
    const destroyed = e.destroyed;

    clearTile(from[0], from[1]);
    if (!destroyed) {
        moveBullet(to[0], to[1]);
    }
    if (destroyed) {
        {
            destroyedArray.push({ x: from[0], y: from[1] });
        }
    }
}

function moveBullet(x, y) {
    const cell = table.rows[y + 1].cells[x + 1];

    cell.textContent = '+';
    cell.style.color = 'yellow';
}
function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

function clearTile(x, y) {
    const cell = table.rows[y + 1].cells[x + 1];

    cell.textContent = '~';
    cell.style.color = 'white';
}

function movePlayer(x, y, num) {
    const cell = table.rows[y + 1].cells[x + 1];

    cell.textContent = '@';
    cell.style.color = num === 1 ? P1COLOR : P2COLOR;
}

function removeDestroyed() {
    for (const [x, y] of destroyedArray) {
        clearTile(x, y);
    }

    destroyedArray.length = 0;
}

function addMessage(message, type) {
    const line = document.createElement('div');

    line.classList.add('output-message', `output-${type}`);
    line.textContent = message;

    output.appendChild(line);

    output.scrollTop = output.scrollHeight;

    return line;
}

function startSimulation() {
    commandInput.disabled = true;
    button.disabled = true;

    const message = addMessage('Simulating[          ]', INFO);

    let count = 0;
    const maxDots = 10;

    simulationInterval = setInterval(() => {
        count = (count + 1) % (maxDots + 1);

        message.textContent =
            `Simulating[${'.'.repeat(count)}${' '.repeat(maxDots - count)}]`;

    }, 200);

    return message;
}

function stopSimulation(message) {
    clearInterval(simulationInterval);

    message.remove();

    commandInput.disabled = false;
    button.disabled = false;

    commandInput.focus();
}