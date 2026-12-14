# GameZone

GameZone is an online mini games platform built with **PHP**, **MySQL**, **JavaScript** and **Python**. Players register, play three classic games, earn points that the server works out, climb the ranks from Noob to Legend, unlock achievements and compete on a leaderboard. An admin manages the users, the games, the achievements and the announcements shown on the dashboard.

![GameZone home page](screenshots/home.png)

## Features

**Visitors** can open the home page, the leaderboard and any player's public profile, and register an account.

**Players** can:

- play **Tic-Tac-Toe** against the computer on Easy, Medium or Hard. The computer's moves come from a Python script, and there are no draws: when the board is full, the oldest X and the oldest O are removed and the game goes on
- play **Number Guessing**, written in plain JavaScript, with numbers from 1 to 20, 1 to 50 or 1 to 100
- play **Card Matching**: find the 8 pairs of fruit cards, shuffled by a Python script
- earn points, move up the ranks (Noob, Rookie, Pro, Master, Legend) and unlock 12 achievements, 4 for each game
- claim a daily bonus of 25 points once a day
- follow other players and see them on the dashboard
- write an "About me", choose a favourite game, change their password or delete their account

**The admin** can:

- check that Python and both scripts are working
- block, unblock, promote or delete users
- turn any game on or off
- add, edit, turn off or delete achievements
- post, edit, hide or delete the announcements shown on the dashboard

## How it works

```mermaid
flowchart LR
    B["Browser: pages and games in JavaScript"] -->|"form POST"| P["_process.php: checks the token and input"]
    P -->|"prepared statement"| D[("MySQL: gamezone_db")]
    P -->|"message and redirect"| B
    B -->|"fetch: board and level"| T["ttt_move.php / get_cards.php"]
    T -->|"shell_exec"| PY["Python: ttt_cpu.py / shuffle_cards.py"]
    PY -->|"prints the move or the deck"| T
    T -->|"JSON"| B
    B -->|"finished game"| S["save_score.php: checks the data, works out the points"]
    S --> D
    S -->|"points, rank, achievements"| B
```

- **Forms.** Every form posts to a `_process.php` file. It checks the secret token and every input, saves the change with a prepared statement, keeps a message in `$_SESSION` and sends the player back to the page, which shows the message.
- **Games.** The games run in the browser. Tic-Tac-Toe asks `ttt_move.php` for the computer's move and Card Matching asks `get_cards.php` for a deck. PHP runs the Python script with `shell_exec()` and `escapeshellarg()`, checks its answer and replies in JSON. Number Guessing needs no server help until the game ends.
- **Points.** When a game ends, `saveScore()` in `js/script.js` sends the game, level, result and number of tries or moves to `save_score.php`. PHP checks that the values are possible, works out the points itself, saves a row in `scores`, unlocks achievements and replies with the new total and rank.
- **Login.** Passwords are saved with `password_hash()`. After login the session id is renewed, and every page reads the account again, so a blocked or deleted player is logged out straight away.

### Points and ranks

| Game | Points |
| --- | --- |
| Tic-Tac-Toe | Win: Easy 50, Medium 100, Hard 200. Loss: 0 |
| Number Guessing | Win: Easy 50, Medium 100, Hard 200, plus 10 for every try left. Loss: 0 |
| Card Matching | 300 for a perfect game (8 moves), 10 less for every extra move, at least 50 |
| Daily bonus | 25, once a day |

The rank comes from a player's total points: Noob 0, Rookie 300, Pro 1,000, Master 2,500 and Legend 5,000.

| Tic-Tac-Toe level | How the computer plays (`python/ttt_cpu.py`) |
| --- | --- |
| Easy | Any empty square |
| Medium | Wins if it can, blocks the player if it must, otherwise any empty square |
| Hard | Wins if it can, blocks if it must, otherwise the centre, then a corner, then a side |

### Database tables

| Table | What it stores |
| --- | --- |
| `users` | Accounts: name, username, email, password hash, role (player or admin), status (active or blocked), About me, favourite game |
| `games` | The three games and whether each one is turned on |
| `scores` | One row for every finished game: player, game, level, result, points |
| `ranks` | Rank names and the points each one needs |
| `achievements` | The achievements of each game and what unlocks them |
| `user_achievements` | Which player unlocked which achievement, and when |
| `announcements` | News from the admin for the dashboard |
| `follows` | Which player follows which player |
| `daily_bonus` | One row for every daily bonus claimed |

## Screenshots

### Player pages

![Dashboard](screenshots/dashboard.png)

| Register | Register: form errors |
| --- | --- |
| ![Register](screenshots/register.png) | ![Register: form errors](screenshots/register-errors.png) |

| Login | Dashboard: daily bonus and following |
| --- | --- |
| ![Login](screenshots/login.png) | ![Dashboard: daily bonus and following](screenshots/dashboard-bonus-following.png) |

| Leaderboard | Player profile |
| --- | --- |
| ![Leaderboard](screenshots/leaderboard.png) | ![Player profile](screenshots/player-profile.png) |

| My profile | Edit profile |
| --- | --- |
| ![My profile](screenshots/my-profile.png) | ![Edit profile](screenshots/edit-profile.png) |

### Games

| Tic-Tac-Toe | Tic-Tac-Toe: the no-draw rule |
| --- | --- |
| ![Tic-Tac-Toe](screenshots/tic-tac-toe.png) | ![Tic-Tac-Toe: the no-draw rule](screenshots/tic-tac-toe-no-draw.png) |

| Tic-Tac-Toe: result | Leaderboard: Tic-Tac-Toe tab |
| --- | --- |
| ![Tic-Tac-Toe: result](screenshots/tic-tac-toe-result.png) | ![Leaderboard: Tic-Tac-Toe tab](screenshots/leaderboard-tic-tac-toe.png) |

| Number Guessing | Number Guessing: win |
| --- | --- |
| ![Number Guessing](screenshots/number-guessing.png) | ![Number Guessing: win](screenshots/number-guessing-win.png) |

| Card Matching | Card Matching: all pairs found |
| --- | --- |
| ![Card Matching](screenshots/card-matching.png) | ![Card Matching: all pairs found](screenshots/card-matching-done.png) |

### Admin pages

![Admin overview with the Python check](screenshots/admin-overview.png)

| Users | Games |
| --- | --- |
| ![Admin: users](screenshots/admin-users.png) | ![Admin: games](screenshots/admin-games.png) |

| Achievements | Announcements |
| --- | --- |
| ![Admin: achievements](screenshots/admin-achievements.png) | ![Admin: announcements](screenshots/admin-announcements.png) |

Email addresses are blurred in the screenshots.

## Run it on your computer

You need **XAMPP** (Apache, PHP 8 and MySQL/MariaDB) and **Python 3**.

1. Put this repository in `C:\xampp\htdocs\GameZone`, either with `git clone` or by downloading the ZIP and extracting it there.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open <http://localhost/phpmyadmin>, click **Import**, choose `database/gamezone.sql` and click **Import**. This creates the `gamezone_db` database with the games, ranks and achievements already filled in. No user accounts are created.
4. Open <http://localhost/GameZone/> and register an account.
5. Make that account the admin. In phpMyAdmin, select `gamezone_db`, open the **SQL** tab and run this with your own username:

   ```sql
   UPDATE users SET role = 'admin' WHERE username = 'your_username';
   ```

6. Open **Admin > Overview** and check that both Python checks say **Working**. If they don't, change the `PYTHON` line in `includes/config.php` to `py` or to the full path of `python.exe`.

The database settings are in `includes/config.php` and use XAMPP's default `root` user with no password. `database/update.sql` adds the newer tables and columns to a database made by an earlier version, keeping its accounts and scores.

## Project structure

```
index.php                   home page
register.php, login.php     forms, handled by register_process.php and login_process.php
dashboard.php               announcements, games, rank, daily bonus, players you follow
tic-tac-toe.php, number-guessing.php, card-matching.php    game pages (game code in js/)
leaderboard.php             top players, for all games or one game
player.php                  a player's public profile; follow_process.php follows or unfollows
profile.php                 overview and edit profile; handled by profile_process.php
save_score.php              saves a finished game and works out the points (JSON)
ttt_move.php                the computer's Tic-Tac-Toe move (runs python/ttt_cpu.py)
get_cards.php               a shuffled deck for Card Matching (runs python/shuffle_cards.py)
bonus_process.php           gives the daily bonus
admin*.php                  admin overview, users, games, achievements, announcements
includes/                   config.php, functions.php, header.php, footer.php and page parts
python/                     ttt_cpu.py, shuffle_cards.py
js/                         script.js (shared) and one file for each game
css/style.css               all the styles
images/                     game pictures and the site icon
database/                   gamezone.sql (new database), update.sql (upgrade an older one)
screenshots/                screenshots used in this README
```

The `includes`, `python` and `database` folders each have a `.htaccess` file, so visitors cannot open those files in the browser.

## Security

- Prepared statements for every query that uses input, which stops SQL injection.
- `htmlspecialchars()`, through the `e()` function, on everything printed in a page, which stops HTML and JavaScript injection.
- Passwords are stored only as hashes. Changing the password or deleting the account asks for the current password.
- A new session id after login, and a secret token in every form of a logged-in player.
- Points are worked out in PHP from values it has checked, never taken from the browser.
- Every argument passed to Python goes through `escapeshellarg()`, and the board is checked before Python runs.

## Notes

This is a college project made to run on a local XAMPP server. The browser reports the result of each game: PHP checks that the result is possible and works out the points, but it cannot prove that the game was really played.

## Team

A BCA mini project at RK University, Rajkot, made by [Tarun Sinha](https://github.com/Tarun-TechLab) and [Yash Harsoda](https://github.com/yash5006) in 2026.
