<?php

require_once 'Card.php';
require_once 'Player.php';

class Game
{
    public array $cards;
    public int $pairs;
    public int $moves;
    public int $found;
    public ?Player $player;
    public array $revealed;
    public string $state;

    private const EMOJI = [
        '🦸',
        '🦹',
        '⚡',
        '🔥',
        '💥',
        '⭐',
        '🌟',
        '💫',
        '✨',
        '🌠',
        '🚀',
        '🛸',
        '👊',
        '🎯',
        '🏆',
        '🎮',
        '🎲',
        '🎪',
        '🎨',
        '🎭',
        '🎬',
        '🎤',
        '🎧',
        '🎸'
    ];

    public function __construct(int $pairs = 6)
    {
        $this->pairs = max(3, min(12, $pairs));
        $this->cards = [];
        $this->moves = 0;
        $this->found = 0;
        $this->player = null;
        $this->revealed = [];
        $this->state = 'init';
    }

    public function start(?Player $player = null): void
    {
        $this->player = $player;
        $this->moves = 0;
        $this->found = 0;
        $this->revealed = [];
        $this->state = 'playing';
        $this->generate();
        $this->shuffle();
    }

    private function generate(): void
    {
        $this->cards = [];
        $emojis = array_slice(self::EMOJI, 0, $this->pairs);

        $id = 0;
        foreach ($emojis as $i => $emoji) {
            $this->cards[] = new Card($id++, "card_$i", $emoji);
            $this->cards[] = new Card($id++, "card_$i", $emoji);
        }
    }

    private function shuffle(): void
    {
        shuffle($this->cards);
    }

    public function reveal(int $id): bool
    {
        if ($this->state !== 'playing' || count($this->revealed) >= 2) {
            return false;
        }

        $card = $this->find($id);
        if (!$card || $card->revealed || $card->matched) {
            return false;
        }

        $card->reveal();
        $this->revealed[] = $card;

        if (count($this->revealed) === 2) {
            $this->moves++;
            $this->check();
        }

        return true;
    }

    private function check(): bool
    {
        if (count($this->revealed) !== 2) {
            return false;
        }

        if ($this->revealed[0]->name === $this->revealed[1]->name) {
            $this->revealed[0]->match();
            $this->revealed[1]->match();
            $this->found++;
            $this->revealed = [];

            if ($this->found === $this->pairs) {
                $this->state = 'finished';
            }
            return true;
        }

        return false;
    }

    public function hide(): void
    {
        foreach ($this->revealed as $card) {
            if (!$card->matched) {
                $card->hide();
            }
        }
        $this->revealed = [];
    }

    private function find(int $id): ?Card
    {
        foreach ($this->cards as $card) {
            if ($card->id === $id) {
                return $card;
            }
        }
        return null;
    }

    public function toArray(): array
    {
        $cards = [];
        foreach ($this->cards as $card) {
            $cards[] = $card->toArray();
        }

        $revealed = [];
        foreach ($this->revealed as $card) {
            $revealed[] = $card->id;
        }

        return [
            'pairs' => $this->pairs,
            'moves' => $this->moves,
            'found' => $this->found,
            'player' => $this->player ? $this->player->toArray() : null,
            'cards' => $cards,
            'revealed' => $revealed,
            'state' => $this->state,
        ];
    }

    public static function fromArray(array $data): Game
    {
        $game = new Game($data['pairs'] ?? 6);
        $game->moves = $data['moves'] ?? 0;
        $game->found = $data['found'] ?? 0;
        $game->state = $data['state'] ?? 'init';

        foreach ($data['cards'] ?? [] as $cardData) {
            $game->cards[] = Card::fromArray($cardData);
        }

        foreach ($data['revealed'] ?? [] as $id) {
            foreach ($game->cards as $card) {
                if ($card->id === $id) {
                    $game->revealed[] = $card;
                    break;
                }
            }
        }

        if (!empty($data['player'])) {
            $game->player = Player::fromArray($data['player']);
        }

        return $game;
    }
}
