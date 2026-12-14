// Tic-Tac-Toe
// The player is X and the computer is O.
// The computer's move comes from ttt_move.php, which runs python/ttt_cpu.py.
// There are no draws: when all 9 squares are full, the oldest X and the
// oldest O are removed and the game goes on.

let board = [];          // 9 squares: 'X', 'O' or '-' (empty)
let xMoves = [];         // squares where X was placed, oldest first
let oMoves = [];         // squares where O was placed, oldest first
let level = 'medium';
let gameOver = false;
let waiting = false;     // true while we wait for the computer
let winLine = null;      // the three winning squares
let gameNumber = 0;      // goes up by one for every new game

const lines = [
    [0, 1, 2], [3, 4, 5], [6, 7, 8],   // rows
    [0, 3, 6], [1, 4, 7], [2, 5, 8],   // columns
    [0, 4, 8], [2, 4, 6]               // diagonals
];

function newGame() {
    gameNumber++;
    board = ['-', '-', '-', '-', '-', '-', '-', '-', '-'];
    xMoves = [];
    oMoves = [];
    level = document.getElementById('level').value;
    gameOver = false;
    waiting = false;
    winLine = null;

    document.getElementById('result').hidden = true;
    setText('status', 'Your turn. You are X.');
    setText('note', '');
    drawBoard();
}

// The player clicked a square
function playerMove(square) {
    if (gameOver || waiting || board[square] !== '-') {
        return;
    }

    setText('note', '');
    board[square] = 'X';
    xMoves.push(square);

    if (hasWon('X')) {
        drawBoard();
        endGame('win');
        return;
    }

    removeOldestIfFull();
    drawBoard();
    computerMove();
}

// Ask the server (and Python) for the computer's move
function computerMove() {
    const thisGame = gameNumber;
    waiting = true;
    setText('status', 'The computer is thinking...');

    fetch('ttt_move.php?board=' + board.join('') + '&level=' + level)
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (thisGame !== gameNumber) {
                return;   // a new game was started while the computer was thinking
            }
            waiting = false;

            if (!data.ok) {
                gameOver = true;
                setText('status', data.message);
                return;
            }

            board[data.move] = 'O';
            oMoves.push(data.move);

            if (hasWon('O')) {
                drawBoard();
                endGame('loss');
                return;
            }

            removeOldestIfFull();
            drawBoard();
            setText('status', 'Your turn.');
        })
        .catch(function () {
            if (thisGame !== gameNumber) {
                return;
            }
            waiting = false;
            gameOver = true;
            setText('status', 'Could not reach the server. Click "New game" to try again.');
        });
}

// No draws: if the board is full, remove the oldest X and the oldest O
function removeOldestIfFull() {
    if (board.indexOf('-') === -1) {
        const oldX = xMoves.shift();
        const oldO = oMoves.shift();
        board[oldX] = '-';
        board[oldO] = '-';
        setText('note', 'The board was full, so the oldest X and the oldest O were removed.');
    }
}

// Does "mark" have three in a row?
function hasWon(mark) {
    for (let i = 0; i < lines.length; i++) {
        const a = lines[i][0];
        const b = lines[i][1];
        const c = lines[i][2];
        if (board[a] === mark && board[b] === mark && board[c] === mark) {
            winLine = lines[i];
            return true;
        }
    }
    return false;
}

function endGame(result) {
    gameOver = true;
    if (result === 'win') {
        setText('status', 'You win!');
    } else {
        setText('status', 'The computer wins this time.');
    }
    saveScore('tic-tac-toe', level, result, {});
}

// Show the board on the page
function drawBoard() {
    // When only one square is empty, the next move fills the board,
    // so the oldest X and O are shown faded (they will be removed).
    let emptyCount = 0;
    for (let i = 0; i < 9; i++) {
        if (board[i] === '-') {
            emptyCount++;
        }
    }

    for (let i = 0; i < 9; i++) {
        const cell = document.getElementById('cell-' + i);
        cell.textContent = (board[i] === '-') ? '' : board[i];
        cell.className = 'ttt-cell';

        if (board[i] === 'X') {
            cell.classList.add('x');
        }
        if (board[i] === 'O') {
            cell.classList.add('o');
        }
        if (!gameOver && emptyCount === 1 && (i === xMoves[0] || i === oMoves[0])) {
            cell.classList.add('old');
        }
        if (winLine !== null && winLine.indexOf(i) !== -1) {
            cell.classList.add('win');
        }
    }
}

function setText(id, text) {
    document.getElementById(id).textContent = text;
}

newGame();   // start the first game when the page opens
