# Card Matching deck.
#
# PHP (get_cards.php) runs it like this:
#     python shuffle_cards.py
#
# It prints 16 card names (8 pairs) in a random order, separated by commas, e.g.
#     pear,apple,lemon,pear,grapes,...

import random

cards = ['apple', 'banana', 'cherry', 'grapes', 'lemon', 'peach', 'pear', 'strawberry']

deck = cards + cards      # every card twice, so there are 8 pairs
random.shuffle(deck)      # mix them up

print(','.join(deck))
