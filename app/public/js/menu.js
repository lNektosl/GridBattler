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
        const code = document.createElement('code');
        code.textContent = name;
        li.append(code, ` ${description}`);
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

    addUserMessage(commandName, null);
}

initialLoadCommands();