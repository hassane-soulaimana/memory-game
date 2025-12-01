<?php

class Card
{
    public int $id;
    public string $name;
    public string $emoji;
    public bool $revealed = false;
    public bool $matched = false;


    public function __construct(int $id, string $name, string $emoji)
    {
        $this->id = $id;
        $this->name = $name;
        $this->emoji = $emoji;
    }

    // --- GETTERS ---
    public function reveal(): void
    {
        $this->revealed = true;
    }

    public function hide(): void
    {
        $this->revealed = false;
    }

    public function match(): void
    {
        $this->matched = true;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'emoji' => $this->emoji,
            'revealed' => $this->revealed,
            'matched' => $this->matched,
        ];
    }

    public static function fromArray(array $data): Card
    {
        $emoji = $data['emoji'] ?? $data['image'] ?? '❓';
        $card = new Card($data['id'], $data['name'], $emoji);
        $card->revealed = $data['revealed'] ?? $data['isRevealed'] ?? false;
        $card->matched = $data['matched'] ?? $data['isMatched'] ?? false;
        return $card;
    }
}
