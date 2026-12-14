<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Override;

enum TaskStatus: string implements HasLabel, HasColor
{
    case TODO = 'todo';
    case IN_PROGRESS = 'in_progress';
    case DONE = 'done';

    public static function default(): self
    {
        return self::TODO;
    }

    #[Override]
    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::TODO => 'todo',
            self::IN_PROGRESS => 'in progress',
            self::DONE => 'done'
        };
    }

    #[Override]
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::TODO => 'warning',
            self::IN_PROGRESS => 'primary',
            self::DONE => 'success'
        };
    }
}
