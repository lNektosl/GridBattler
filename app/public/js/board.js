function moveBullet(x, y) {
    const cell = table.rows[y + 1].cells[x + 1];
 
    cell.textContent = '+';
    cell.style.color = 'yellow';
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
 