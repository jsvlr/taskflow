<?php

use App\Filament\Resources\Tasks\Schemas\TaskForm;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MemberSeeder;
use Filament\Forms\Components\Select;
use Filament\Forms\FormsComponent;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('lists only members in the task assignee options', function (): void {
    $memberRole = Role::create([
        'name' => 'member',
        'guard_name' => 'web',
    ]);

    $member = User::factory()->create(['name' => 'Assignable Member']);
    $member->assignRole($memberRole);
    User::factory()->create(['name' => 'Regular User']);

    $livewire = new class extends FormsComponent
    {
        public function render(): string
        {
            return '';
        }
    };

    $schema = TaskForm::configure(Schema::make($livewire)->model(Task::class));
    $assigneeSelect = $schema->getComponent(
        fn ($component): bool => $component instanceof Select && $component->getName() === 'assigned_to',
    );

    expect($assigneeSelect)->toBeInstanceOf(Select::class)
        ->and($assigneeSelect->getOptionsFromRelationship())
        ->toBe([$member->getKey() => $member->name]);
});

it('saves the selected member through the assigned_to foreign key', function (): void {
    $memberRole = Role::create([
        'name' => 'member',
        'guard_name' => 'web',
    ]);

    $currentMember = User::factory()->create();
    $currentMember->assignRole($memberRole);

    $newMember = User::factory()->create();
    $newMember->assignRole($memberRole);

    $project = Project::create([
        'name' => 'Launch project',
        'slug' => 'launch-project',
    ]);

    $task = Task::create([
        'project_id' => $project->getKey(),
        'assigned_to' => $currentMember->getKey(),
        'created_by' => $currentMember->getKey(),
        'title' => 'Prepare launch',
        'slug' => 'prepare-launch',
        'status' => TaskStatus::TODO,
        'priority' => TaskPriority::LOW,
    ]);

    $task->assignedTo()->associate($newMember);
    $task->save();

    expect($task->fresh()->getAttribute('assigned_to'))
        ->toBe($newMember->getKey());
});

it('seeds a member as part of the default database seeding process', function (): void {
    $this->seed(DatabaseSeeder::class);

    expect(User::role('member')->count())->toBe(1);
});

it('does not create duplicate members when the member seeder runs again', function (): void {
    app(MemberSeeder::class)->run();
    app(MemberSeeder::class)->run();

    expect(User::role('member')->count())->toBe(1);
});
