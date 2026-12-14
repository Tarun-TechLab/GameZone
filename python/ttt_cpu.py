# Tic-Tac-Toe computer player.
#
# PHP (ttt_move.php) runs it like this:
#     python ttt_cpu.py X---O---- hard
#
# The board is 9 characters, read from the top-left square to the bottom-right:
#     X = player,  O = computer,  - = empty square
# Squares are numbered:   0 | 1 | 2
#                         3 | 4 | 5
#                         6 | 7 | 8
# The script prints the number of the square the computer chooses.

import sys
import random

# The 8 ways to get three in a row
LINES = [
    [0, 1, 2], [3, 4, 5], [6, 7, 8],   # rows
    [0, 3, 6], [1, 4, 7], [2, 5, 8],   # columns
    [0, 4, 8], [2, 4, 6],              # diagonals
]


def find_winning_square(board, mark):
    # If "mark" has two in a line and the third square is empty,
    # return that empty square. Otherwise return -1.
    for line in LINES:
        a = line[0]
        b = line[1]
        c = line[2]
        if board[a] == mark and board[b] == mark and board[c] == '-':
            return c
        if board[a] == mark and board[c] == mark and board[b] == '-':
            return b
        if board[b] == mark and board[c] == mark and board[a] == '-':
            return a
    return -1


def choose_move(board, level):
    empty = []
    for i in range(9):
        if board[i] == '-':
            empty.append(i)

    # Easy: any empty square
    if level == 'easy':
        return random.choice(empty)

    # Medium and Hard: first try to win, then block the player
    move = find_winning_square(board, 'O')
    if move != -1:
        return move

    move = find_winning_square(board, 'X')
    if move != -1:
        return move

    # Medium: otherwise any empty square
    if level == 'medium':
        return random.choice(empty)

    # Hard: otherwise the centre, then the corners, then the sides
    for square in [4, 0, 2, 6, 8, 1, 3, 5, 7]:
        if board[square] == '-':
            return square


# ---- Start here ----
if len(sys.argv) != 3:
    print('Usage: python ttt_cpu.py BOARD LEVEL')
    sys.exit(1)

board = sys.argv[1]
level = sys.argv[2]

if len(board) != 9 or '-' not in board:
    print('The board must have 9 squares and at least one empty square.')
    sys.exit(1)

print(choose_move(board, level))
