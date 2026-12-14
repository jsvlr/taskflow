<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->autofocus()
                    ->autocomplete(false)
                    ->prefixIcon(Heroicon::User)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug($state ?? ''))),

                TextInput::make('slug')
                    ->readOnly()
                    ->required()
                    ->helperText('This field is auto-generated after you fill up a name')
                    ->prefixIcon(Heroicon::GlobeAlt),

                RichEditor::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
