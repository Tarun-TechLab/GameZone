// Card Matching
// 16 cards (8 pairs) lie face down. Turn over two cards at a time.
// The order of the cards comes from get_cards.php, which runs python/shuffle_cards.py.

// The picture shown for each card name
const icons = {
    apple: '🍎', banana: '🍌', cherry: '🍒', grapes: '🍇',
    lemon: '🍋', peach: '🍑', pear: '🍐', strawberry: '🍓'
};

let cards = [];          // card names, in the order they lie on the table
let firstCard = null;    // number of the first card turned over
let secondCard = null;   // number of the second card turned over
let moves = 0;           // one move = turning over two cards
let pairs = 0;
let busy = true;         // true while cards cannot be clicked
let timer = null;        // turns two wrong cards back over

function newGame() {
    clearTimeout(timer);
    busy = true;
    document.getElementById('result').hidden = true;
    setText('status', 'Shuffling the cards...');

    fetch('get_cards.php')
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (!data.ok) {
                setText('status', data.message);
                return;
            }

            cards = data.cards;
            firstCard = null;
            secondCard = null;
            moves = 0;
            pairs = 0;
            busy = false;

            drawCards();
            updateCounters();
            setText('status', 'Find all 8 pairs.');
        })
        .catch(function () {
            setText('status', 'Could not reach the server. Click "New game" to try again.');
        });
}

// Put 16 face-down cards on the page
function drawCards() {
    const grid = document.getElementById('cards');
    grid.innerHTML = '';

    for (let i = 0; i < cards.length; i++) {
        const card = document.createElement('button');
        card.type = 'button';
        card.className = 'memory-card';
        card.id = 'card-' + i;
        card.onclick = function () {
            turnCard(i);
        };
        grid.appendChild(card);
    }
}

// The player clicked card number "index"
function turnCard(index) {
    const card = document.getElementById('card-' + index);

    if (busy || index === firstCard || card.classList.contains('matched')) {
        return;
    }

    // Show the card
    card.classList.add('open');
    card.textContent = icons[cards[index]];

    if (firstCard === null) {
        firstCard = index;
        return;
    }

    // This is the second card of the move
    secondCard = index;
    moves++;

    if (cards[firstCard] === cards[secondCard]) {
        // A pair! Keep both cards open
        document.getElementById('card-' + firstCard).classList.add('matched');
        document.getElementById('card-' + secondCard).classList.add('matched');
        pairs++;
        firstCard = null;
        secondCard = null;
        updateCounters();

        if (pairs === 8) {
            busy = true;
            setText('status', 'Well done! You found all pairs in ' + moves + ' moves.');
            saveScore('card-matching', 'none', 'win', { moves: moves });
        }
    } else {
        // Not a pair: turn both cards back after a short time
        busy = true;
        updateCounters();
        timer = setTimeout(function () {
            closeCard(firstCard);
            closeCard(secondCard);
            firstCard = null;
            secondCard = null;
            busy = false;
        }, 800);
    }
}

function closeCard(index) {
    const card = document.getElementById('card-' + index);
    card.classList.remove('open');
    card.textContent = '';
}

function updateCounters() {
    setText('moves', moves);
    setText('pairs', pairs);
}

function setText(id, text) {
    document.getElementById(id).textContent = text;
}

newGame();   // deal the first game when the page opens
