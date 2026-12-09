<?php

namespace App\Livewire\Subscribers;

use App\Models\ReadingRoute;
use App\Models\Subscriber;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.ishtirak')]
#[Title('Subscribers')]
class Index extends Component
{
    use WithPagination;

    // ---- list filters (kept in the URL so a filtered view can be shared) ----
    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'route')]
    public string $routeFilter = '';

    #[Url(as: 'type')]
    public string $typeFilter = '';

    #[Url(as: 'status')]
    public string $statusFilter = 'active'; // active | ended | all

    // ---- form state ----
    public bool $showForm = false;
    public ?int $editingId = null;

    public string $full_name = '';
    public string $building = '';
    public string $unit = '';
    public string $phone = '';
    public string $route_id = '';
    public string $billing_type = Subscriber::METERED;
    public string $amperage = '';
    public string $meter_number = '';
    public string $initial_reading = '';

    public string $notice = '';

    // ------------------------------------------------------------------
    // Validation (mirrors the database CHECK constraints, TDD 4.3)
    // ------------------------------------------------------------------
    protected function rules(): array
    {
        $metered = $this->billing_type === Subscriber::METERED;

        return [
            'full_name' => ['required', 'string', 'max:120'],
            'building' => ['required', 'string', 'max:120'],
            'unit' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\s\-()]{6,20}$/'],
            'route_id' => ['required', 'exists:reading_routes,id'],
            'billing_type' => ['required', Rule::in([Subscriber::METERED, Subscriber::FIXED])],
            'amperage' => ['required', 'integer', 'min:1', 'max:65535'],
            'meter_number' => $metered
                ? ['required', 'string', 'max:30', Rule::unique('subscribers', 'meter_number')->ignore($this->editingId)]
                : ['nullable'],
            'initial_reading' => $metered
                ? ['required', 'numeric', 'min:0', 'max:9999999.9', 'regex:/^\d+(\.\d)?$/']
                : ['nullable'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'full_name' => 'full name',
            'route_id' => 'route',
            'billing_type' => 'billing type',
            'meter_number' => 'meter number',
            'initial_reading' => 'starting reading',
        ];
    }

    protected function messages(): array
    {
        return [
            'phone.regex' => 'Use digits only, for example 70 123 456 or +961 70 123 456.',
            'initial_reading.regex' => 'Use a number with at most one decimal, for example 1250.5.',
            'meter_number.unique' => 'This meter number is already used by another subscriber.',
        ];
    }

    // ------------------------------------------------------------------
    // Filters
    // ------------------------------------------------------------------
    public function updated(string $name): void
    {
        if (in_array($name, ['search', 'routeFilter', 'typeFilter', 'statusFilter'], true)) {
            $this->resetPage();
        }
    }

    public function updatedBillingType(): void
    {
        $this->resetValidation(['meter_number', 'initial_reading']);
    }

    // ------------------------------------------------------------------
    // Form actions
    // ------------------------------------------------------------------
    public function create(): void
    {
        $this->resetForm();
        $this->notice = '';
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $s = Subscriber::findOrFail($id);

        $this->resetForm();
        $this->notice = '';
        $this->editingId = $s->id;
        $this->full_name = $s->full_name;
        $this->building = $s->building;
        $this->unit = (string) $s->unit;
        $this->phone = (string) $s->phone;
        $this->route_id = (string) $s->route_id;
        $this->billing_type = $s->billing_type;
        $this->amperage = (string) $s->amperage;
        $this->meter_number = (string) $s->meter_number;
        $this->initial_reading = $s->initial_reading === null ? '' : (string) $s->initial_reading;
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
        $metered = $data['billing_type'] === Subscriber::METERED;

        // TODO (team rule to agree): once readings or bills exist for a subscriber,
        // changing billing_type / meter_number / initial_reading should be blocked.

        $payload = [
            'route_id' => (int) $data['route_id'],
            'full_name' => trim($data['full_name']),
            'building' => trim($data['building']),
            'unit' => $this->blankToNull($data['unit'] ?? null),
            'phone' => $this->blankToNull($data['phone'] ?? null),
            'billing_type' => $data['billing_type'],
            'amperage' => (int) $data['amperage'],
            'meter_number' => $metered ? trim($data['meter_number']) : null,
            'initial_reading' => $metered ? $data['initial_reading'] : null,
        ];

        if ($this->editingId) {
            Subscriber::findOrFail($this->editingId)->update($payload);
            $this->notice = $payload['full_name'] . ' was updated.';
        } else {
            Subscriber::create($payload);
            $this->notice = $payload['full_name'] . ' was added.';
        }

        $this->closeForm();
    }

    /** Ends a subscription (soft delete). History is kept. */
    public function endSubscription(int $id): void
    {
        $s = Subscriber::findOrFail($id);
        $s->delete();
        $this->notice = $s->full_name . "'s subscription was ended.";
    }

    public function restore(int $id): void
    {
        $s = Subscriber::onlyTrashed()->findOrFail($id);
        $s->restore();
        $this->notice = $s->full_name . ' was restored.';
    }

    // ------------------------------------------------------------------
    // Render
    // ------------------------------------------------------------------
    public function render()
    {
        $query = Subscriber::query()->with('route');

        if ($this->statusFilter === 'ended') {
            $query->onlyTrashed();
        } elseif ($this->statusFilter === 'all') {
            $query->withTrashed();
        }

        if ($this->search !== '') {
            $like = '%' . addcslashes($this->search, '%_\\') . '%';
            $query->where(function ($q) use ($like) {
                $q->where('full_name', 'like', $like)
                    ->orWhere('building', 'like', $like)
                    ->orWhere('unit', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('meter_number', 'like', $like);
            });
        }

        if ($this->routeFilter !== '') {
            $query->where('route_id', (int) $this->routeFilter);
        }

        if (in_array($this->typeFilter, [Subscriber::METERED, Subscriber::FIXED], true)) {
            $query->where('billing_type', $this->typeFilter);
        }

        return view('livewire.subscribers.index', [
            'subscribers' => $query->orderBy('full_name')->orderBy('id')->paginate(15),
            'routes' => ReadingRoute::orderBy('name')->get(),
            'totals' => [
                'active' => Subscriber::count(),
                'metered' => Subscriber::where('billing_type', Subscriber::METERED)->count(),
                'fixed' => Subscriber::where('billing_type', Subscriber::FIXED)->count(),
                'routes' => ReadingRoute::count(),
            ],
        ]);
    }

    // ------------------------------------------------------------------
    private function resetForm(): void
    {
        $this->reset([
            'editingId', 'full_name', 'building', 'unit', 'phone', 'route_id',
            'billing_type', 'amperage', 'meter_number', 'initial_reading',
        ]);
        $this->resetValidation();
    }

    private function blankToNull(?string $value): ?string
    {
        $value = $value === null ? null : trim($value);

        return $value === '' ? null : $value;
    }
}
