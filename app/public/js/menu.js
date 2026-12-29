let commands = {};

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

initialLoadCommands();