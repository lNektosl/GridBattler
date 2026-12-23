function addMessage(message, type) {
    const line = document.createElement('div');
 
    line.classList.add('output-message', `output-${type}`);
    line.textContent = `[${type.toUpperCase()}] ${message}`;
 
    output.appendChild(line);
 
    output.scrollTop = output.scrollHeight;
 
    return line;
}
 
function clearMessages(){
    output.replaceChildren();
}
 