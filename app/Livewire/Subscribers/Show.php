<?php

namespace App\Livewire\Subscribers;

use App\Models\Subscriber;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.ishtirak')]
#[Title('Subscriber')]
class Show extends Component
{
    public int $subscriberId;

    public function mount($id): void
    {
        // Ended subscribers can still be opened: their history must stay readable.
        $this->subscriberId = Subscriber::withTrashed()->findOrFail($id)->id;
    }

    public function render()
    {
        // TODO (Security role): only owner and office_staff may see this page.
        // BR-07: the phone number is never sent to readers.
        return view('livewire.subscribers.show', [
            'subscriber' => Subscriber::withTrashed()->with('route.reader')->findOrFail($this->subscriberId),
        ]);
    }
}
