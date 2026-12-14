<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Task details')
                    ->description('Set the task name, project, and the member responsible for it.')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255)
                                    ->autofocus()
                                    ->autocomplete(false)
                                    ->placeholder('e.g. Prepare project proposal')
                                    ->prefixIcon(Heroicon::PencilSquare)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn(?string $state, Set $set) => $set('slug', Str::slug($state ?? ''))),

                                TextInput::make('slug')
                                    ->readOnly()
                                    ->required()
                                    ->unique()
                                    ->helperText('Generated automatically from the task title.')
                                    ->prefixIcon(Heroicon::Link),

                                Select::make('project_id')
                                    ->label('Project')
                                    ->required()
                                    ->relationship('project', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Choose a project'),

                                Select::make('assigned_to')
                                    ->label('Assign to member')
                                    ->required()
                                    ->relationship('assignedTo', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->loadingMessage('Loading members...')
                                    ->noSearchResultsMessage('No member found.')
                                    ->placeholder('Choose a member')
                                    ->helperText('Only members are available for assignment.')
                                    ->prefixIcon(Heroicon::User),

                                RichEditor::make('description')
                                    ->placeholder('Add task details or instructions...')
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),

                Section::make('Planning')
                    ->description('Set the task status, priority, and deadline.')
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('status')
                                    ->label('Status')
                                    ->required()
                                    ->options(TaskStatus::class)
                                    ->default(TaskStatus::TODO->value),

                                Select::make('priority')
                                    ->label('Priority')
                                    ->required()
                                    ->options(TaskPriority::class)
                                    ->default(TaskPriority::LOW->value),

                                DatePicker::make('due_date')
                                    ->label('Due date')
                                    ->native(false)
                                    ->placeholder('Select a deadline')
                                    ->helperText('Optional'),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
