<div>
    <div class="page-head">
        <div>
            <p class="eyebrow">Register</p>
            <h1>Routes</h1>
            <p class="muted">A route is a walking order of subscribers. Each route has one meter reader.</p>
        </div>
        {{-- Only one yellow button per screen: while the form is open, the yellow one is Save. --}}
        <button type="button" class="btn {{ $showForm ? '' : 'btn-primary' }}" wire:click="create">+ Add route</button>
    </div>

    @if ($notice)
        <div class="banner banner-ok" role="status">{{ $notice }}</div>
    @endif

    @if ($error)
        <div class="banner banner-bad" role="alert">{{ $error }}</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>Route</th>
                <th>Reader</th>
                <th class="num">Active subscribers</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse ($routes as $route)
                <tr wire:key="route-{{ $route->id }}">
                    <td><strong>{{ $route->name }}</strong></td>
                    <td>
                        @if ($route->reader)
                            {{ $route->reader->name }}
                        @else
                            <span class="chip chip-warn">No reader</span>
                        @endif
                    </td>
                    <td class="num mono">
                        <a class="link" href="{{ url('/customers?route=' . $route->id) }}">{{ $route->subscribers_count }}</a>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-sm" wire:click="edit({{ $route->id }})">Edit</button>
                        <button type="button" class="btn btn-sm btn-ghost"
                                wire:click="delete({{ $route->id }})"
                                wire:confirm="Delete this route? This cannot be undone.">Delete</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">No routes yet. Add the first one.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="scrim" wire:click.self="closeForm">
            <form class="modal" wire:submit="save" role="dialog" aria-modal="true" aria-labelledby="route-form-title">
                <div class="modal-head">
                    <div>
                        <p class="eyebrow">{{ $editingId ? 'Edit' : 'New' }}</p>
                        <h2 id="route-form-title">{{ $editingId ? 'Edit route' : 'Add route' }}</h2>
                    </div>
                    <button type="button" class="btn btn-sm btn-ghost" wire:click="closeForm">Close</button>
                </div>

                <div class="form-grid">
                    <label class="field span-2">
                        <span>Route name</span>
                        <input type="text" class="input @error('name') is-invalid @enderror" wire:model="name" placeholder="Route D - Gemmayze" autocomplete="off">
                        @error('name') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    <label class="field span-2">
                        <span>Reader (optional)</span>
                        <select class="input @error('reader_id') is-invalid @enderror" wire:model="reader_id">
                            <option value="">No reader yet</option>
                            @foreach ($readers as $reader)
                                <option value="{{ $reader->id }}">{{ $reader->name }}</option>
                            @endforeach
                        </select>
                        @error('reader_id') <span class="error">{{ $message }}</span> @enderror
                    </label>

                    @if ($readers->isEmpty())
                        <div class="banner banner-info span-2">There are no active users with the reader role yet, so the reader can be assigned later.</div>
                    @endif
                </div>

                <div class="modal-foot">
                    <button type="button" class="btn" wire:click="closeForm">Cancel</button>
                    <button type="submit" class="btn btn-primary">{{ $editingId ? 'Save changes' : 'Add route' }}</button>
                </div>
            </form>
        </div>
    @endif
</div>
