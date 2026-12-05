console.log(players);

players.forEach((player) => {
    console.log(player.x, player.y);
});

const table = document.getElementById('gameTable');

let p2 = table.rows[players[0].x + 1].cells[players[0].y + 1];
let p1 = table.rows[players[1].x + 1].cells[players[1].y + 1];

const commandHistory = [];
const allCommands = [];
let historyIndex = -1;
let events = [];
const MAX_HISTORY = 10;
const PLAYER1 = 'player 1';
const PLAYER2 = 'player 2';
const P1COLOR = 'red';
const P2COLOR = 'green';

const ERROR = "error";
const INFO = "info";
const SUCCESS = "success";
const COMMANDS_LIMMIT = 5;



p1.style.color = P1COLOR;
p2.style.color = P2COLOR;

const commandLabel = document.getElementById('commandLabel');
const commandInput = document.getElementById('command');
const output_container = document.getElementById('output')
const button = document.getElementById('submit');
let activePlayer = PLAYER1;

let commandEntered = 0;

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
                    y = args[i].toUpperCase().charCodeAt(0) - 65;
                } else if (/^\d+$/.test(args[i])) {
                    x = parseInt(args[i], 10) - 1;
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
            events = data.result.flat();
            renderResult(events);
        } catch (error) {
            console.error("Invalid JSON response from server:", text);
            return;
        }

        if (!response.ok) {
            throw new Error(data.message);
        }

        console.log('Simulation result:', data.result);

        if (data.success) {
            allCommands.length = 0;
        }

    } catch (error) {
        console.error('Error sending commands:', error);
    }
}

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

async function renderResult(events) {

    for (let i = 0; i < events.length; i++) {
        const e = events[i];

        if (e.target.type !== 'player') continue;

        const [fromX, fromY] = e.from;
        const [toX, toY] = e.to;

        const playerNum = e.target.playerNum;

        clearTile(fromX, fromY);

        if (!e.destroyed) {
            movePlayer(toX, toY, playerNum);
        }

        const nextEvent = events[i + 1];

        if (
            playerNum === 2 ||
            (nextEvent && nextEvent.target.playerNum === 1)
        ) {
            await sleep(1000);
        }
    }
}

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

function clearTile(x, y) {
    x++;
    y++;
    table.rows[x].cells[y].textContent = '~';
    table.rows[x].cells[y].style.color = 'white';
}

function movePlayer(x, y, num) {
    x++;
    y++;
    table.rows[x].cells[y].textContent = '@';

    if (num === 1) {
        table.rows[x].cells[y].style.color = P1COLOR;
    } else {
        table.rows[x].cells[y].style.color = P2COLOR;
    }
}


function addMessage(message, type) {
    const line = document.createElement('div');

    line.classList.add('output-message', `output-${type}`);
    line.textContent = message;

    output.appendChild(line);

    output.scrollTop = output.scrollHeight;
}