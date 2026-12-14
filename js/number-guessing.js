// Number Guessing
// The computer picks a secret number. After every guess the player is told
// whether the secret number is higher or lower.

// Settings for each level.
// If you change "tries", change $max_tries in save_score.php too.
const levels = {
    easy:   { max: 20,  tries: 6 },
    medium: { max: 50,  tries: 7 },
    hard:   { max: 100, tries: 7 }
};

let level;
let secretNumber;
let triesLeft;
let triesUsed;
let gameOver;

function newGame() {
    level = document.getElementById('level').value;
    secretNumber = Math.floor(Math.random() * levels[level].max) + 1;
    triesLeft = levels[level].tries;
    triesUsed = 0;
    gameOver = false;

    document.getElementById('range').textContent = 'I am thinking of a number between 1 and ' + levels[level].max + '.';
    document.getElementById('guess').max = levels[level].max;
    document.getElementById('guess').value = '';
    document.getElementById('guess').disabled = false;
    document.getElementById('guess-button').disabled = false;
    document.getElementById('tries').textContent = triesLeft;
    document.getElementById('previous').innerHTML = '';
    document.getElementById('result').hidden = true;
    showMessage('Make your first guess.');
    document.getElementById('guess').focus();
}

function checkGuess() {
    if (gameOver) {
        return;
    }

    const input = document.getElementById('guess');
    const guess = parseInt(input.value);
    const max = levels[level].max;

    if (isNaN(guess) || guess < 1 || guess > max) {
        showMessage('Please enter a number from 1 to ' + max + '.');
        return;
    }

    triesUsed++;
    triesLeft--;
    document.getElementById('tries').textContent = triesLeft;
    input.value = '';
    input.focus();

    if (guess === secretNumber) {
        addPreviousGuess(guess, 'correct');
        showMessage('Correct! The number was ' + secretNumber + '. You found it in ' + triesUsed + ' tries.');
        endGame('win');
    } else if (triesLeft === 0) {
        addPreviousGuess(guess, 'wrong');
        showMessage('No tries left. The number was ' + secretNumber + '.');
        endGame('loss');
    } else if (guess < secretNumber) {
        addPreviousGuess(guess, 'low');
        showMessage(guess + ' is too low. Try a higher number.');
    } else {
        addPreviousGuess(guess, 'high');
        showMessage(guess + ' is too high. Try a lower number.');
    }
}

function endGame(result) {
    gameOver = true;
    document.getElementById('guess').disabled = true;
    document.getElementById('guess-button').disabled = true;
    saveScore('number-guessing', level, result, { tries: triesUsed });
}

function showMessage(text) {
    document.getElementById('message').textContent = text;
}

// Shows the guess as a small coloured chip under the input box
function addPreviousGuess(guess, type) {
    const chip = document.createElement('span');
    chip.className = 'chip ' + type;
    if (type === 'low') {
        chip.textContent = guess + ' ↑';
    } else if (type === 'high') {
        chip.textContent = guess + ' ↓';
    } else {
        chip.textContent = guess;
    }
    document.getElementById('previous').appendChild(chip);
}

newGame();   // start the first game when the page opens
