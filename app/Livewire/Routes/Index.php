<?php

namespace App\Livewire\Routes;

use App\Models\ReadingRoute;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('components.layouts.ishtirak')]
#[Title('Routes')]
class Index extends Component
{
    public bool $showForm = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $reader_id = '';

    public string $notice = '';
    public string $error = '';

    // ------------------------------------------------------------------
    // Validation
    // ------------------------------------------------------------------
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80', Rule::unique('reading_routes', 'name')->ignore($this->editingId)],
            'reader_id' => [
                'nullable',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if ($value !== '' && $value !== null && ! $this->readers()->contains('id', (int) $value)) {
                        $fail('Choose a reader from the list.');
                    }
                },
            ],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['name' => 'route name', 'reader_id' => 'reader'];
    }

    protected function messages(): array
    {
        return ['name.unique' => 'There is already a route with this name.'];
    }

    // ------------------------------------------------------------------
    // Actions
    // ------------------------------------------------------------------
    public function create(): void
    {
        $this->clearMessages();
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $route = ReadingRoute::findOrFail($id);

        $this->clearMessages();
        $this->resetForm();
        $this->editingId = $route->id;
        $this->name = $route->name;
        $this->reader_id = $route->reader_id ? (string) $route->reader_id : '';
        $this->showForm = true;
    }

    public function closeForm(): void
    {
        $this->showForm = false;
        $this->resetForm();
    }

    public function save(): void
    {
        $data = $this->validate();

        $payload = [
            'name' => trim($data['name']),
            'reader_id' => ($data['reader_id'] ?? '') === '' ? null : (int) $data['reader_id'],
        ];

        if ($this->editingId) {
            ReadingRoute::findOrFail($this->editingId)->update($payload);
            $this->notice = $payload['name'] . ' was updated.';
        } else {
            ReadingRoute::create($payload);
            $this->notice = $payload['name'] . ' was added.';
        }

        $this->closeForm();
    }

    public function delete(int $id): void
    {
        $this->clearMessages();
        $route = ReadingRoute::findOrFail($id);

        // The database also blocks this (foreign key), including ended subscribers.
        if ($route->subscribers()->withTrashed()->exists()) {
            $this->error = $route->name . ' still has subscribers (including ended ones), so it cannot be deleted. Move them to another route first.';

            return;
        }

        $route->delete();
        $this->notice = $route->name . ' was deleted.';
    }

    // ------------------------------------------------------------------
    // Render
    // ------------------------------------------------------------------
    public function render()
    {
        return view('livewire.routes.index', [
            'routes' => ReadingRoute::with('reader')->withCount('subscribers')->orderBy('name')->get(),
            'readers' => $this->readers(),
        ]);
    }

    /** Active users that hold the "collector" role (the meter readers). */
    private function readers(): Collection
    {
        $roleExists = Role::where('name', 'collector')->where('guard_name', 'web')->exists();

        if (! $roleExists) {
            return collect();
        }

        return User::role('collector')->where('is_active', true)->orderBy('name')->get();
    }

    private function clearMessages(): void
    {
        $this->notice = '';
        $this->error = '';
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'reader_id']);
        $this->resetValidation();
    }
}
