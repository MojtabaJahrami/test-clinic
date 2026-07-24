<?php

namespace App\Support;

class Slot
{
    public function __construct(
        public string $start,
        public string $end,
        public ?int $scheduleId = null,
    ) {}

    public function key(): string
    {
        return "{$this->start}-{$this->end}";
    }

    public function toArray(): array
    {
        return ['start' => $this->start, 'end' => $this->end, 'schedule_id' => $this->scheduleId];
    }
}
