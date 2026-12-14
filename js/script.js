// Code shared by many pages.

// Show or hide what was typed in a password box (the eye button next to it)
function togglePassword(id, button) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = '🙈';
        button.title = 'Hide password';
    } else {
        input.type = 'password';
        button.textContent = '👁️';
        button.title = 'Show password';
    }
}

// ---------------------------------------------------------------- Games

// Sends a finished game to save_score.php, then shows the points,
// the rank and any new achievements in the result box.
//   game   'tic-tac-toe', 'number-guessing' or 'card-matching'
//   level  'easy', 'medium', 'hard' (or 'none')
//   result 'win' or 'loss'
//   extra  more values to send, for example { moves: 14 }
function saveScore(game, level, result, extra) {
    const form = new FormData();
    form.append('game', game);
    form.append('level', level);
    form.append('result', result);
    for (const key in extra) {
        form.append(key, extra[key]);
    }

    fetch('save_score.php', { method: 'POST', body: form })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            showResult(data);
        })
        .catch(function () {
            showResult({ ok: false, message: 'Your score could not be saved. Please check that the server is running.' });
        });
}

// Fills the result box under the game.
function showResult(data) {
    const box = document.getElementById('result');
    box.innerHTML = '';
    box.hidden = false;

    if (!data.ok) {
        addLine(box, data.message, 'result-error');
        return;
    }

    addLine(box, '+' + data.score + ' points', 'result-points');
    addLine(box, 'Total score: ' + data.total + '  |  Rank: ' + data.rank, '');

    if (data.rank_up) {
        addLine(box, 'Rank up! You are now ' + data.rank + '.', 'result-rank');
    }

    for (let i = 0; i < data.achievements.length; i++) {
        const achievement = data.achievements[i];
        addLine(box, achievement.icon + ' ' + achievement.name + ' unlocked!', 'result-achievement');
    }

    box.scrollIntoView({ block: 'nearest', behavior: 'smooth' });   // on small screens the box is below the board
}

// Adds one line of text to the result box.
// textContent is used (not innerHTML) so text from the server is never run as HTML.
function addLine(box, text, className) {
    const line = document.createElement('p');
    line.textContent = text;
    line.className = className;
    box.appendChild(line);
}
