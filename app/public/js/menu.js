let commands = [];

async function initialLoadCommands() {
    const response = await fetch('/api/menu', {
        method: 'GET',
        headers: { 'Content-Type': 'application/json' },

    });
    const data = await response.json();

    const items = Object.entries(data.commands).map(([name, description]) => {
        commands.push(name);
        const li = document.createElement('li');
        li.textContent = `${name} - ${description}`;
        return li;
    });

    document.getElementById('leftList').replaceChildren(...items);
}

function addCommand() {
    const parsedCommand = readCommand();

    if (!parsedCommand) {
        return;
    }

    const { commandName } = parsedCommand;

    if (commandName === 'clear') {
        clearMessages();
        return;
    }

    if (!commands.includes(commandName)) {
        addMessage(`Unknown command: ${commandName}`, ERROR);
        return;
    }

    addMessage(`Command accepted: ${commandName}`, SUCCESS);
}

initialLoadCommands();