<?php

class Player
{
    public int $id;
    public string $name;
    public int $score;

    public function __construct(int $id, string $name, int $score = 0)
    {
        $this->id = $id;
        $this->name = $name;
        $this->score = $score;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'score' => $this->score,
        ];
    }

    public static function fromArray(array $data): Player
    {
        return new Player(
            $data['id'],
            $data['name'],
            $data['score'] ?? 0
        );
    }
}
