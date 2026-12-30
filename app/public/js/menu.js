let commands = [];

async function LoadCommands() {
    const response = await fetch('/api/menu', {
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },

    });
    const data = await response.json();

    const items = Object.entries(data.commands).map(([name, description]) => {
        commands.push(name);
        const li = document.createElement('li');
        const code = document.createElement('code');
        code.textContent = name;
        li.append(code, ` ${description}`);
        return li;
    });

    document.getElementById('leftList').replaceChildren(...items);
}

LoadCommands();

window.addEventListener('popstate', () => {
    LoadCommands();
});

function addCommand() {
    const parsedCommand = readCommand();

    if (!parsedCommand) {
        return;
    }

    const { commandName, args } = parsedCommand;

    if (commandName === 'clear') {
        clearMessages();
        return;
    }

    if (!commands.includes(commandName)) {
        addMessage(`Unknown command: ${commandName}`, ERROR);
        return;
    }
    sendMenuCommand(commandName, args);
    addUserMessage([commandName, ...args].join(' '));
}

async function sendMenuCommand(command, args) {
    try {
        const response = await fetch('/api/menuCommand', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ command, args })
        });
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.output);
        }
        if (data.nextState) {
            history.pushState({}, '', data.nextState);
            LoadCommands()
        }
        addMessage(data.output, SUCCESS);

    } catch (error) {
        console.error('Error sending command:', error);
        addMessage(error.message, ERROR);
    }
}