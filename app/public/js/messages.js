function addMessage(message, type) {
    const line = document.createElement('div');

    line.classList.add('output-message', `output-${type}`);
    line.textContent = `[${type.toUpperCase()}] ${message}`;

    output.appendChild(line);

    output.scrollTop = output.scrollHeight;

    return line;
}

function addUserMessage(message) {
    const line = document.createElement('div');
    const prefix = "GridBattler:\\Users\\"

    line.classList.add('output-message');
    line.textContent = `${prefix}${username || 'Guest'}> ${message}`

    output.appendChild(line);

    output.scrollTop = output.scrollHeight;

    return line;
}

function clearMessages() {
    output.replaceChildren();
}
