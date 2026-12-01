<div>
    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $subscriber->code }}</p>
            <h1>{{ $subscriber->full_name }}</h1>
            <p class="muted">
                @if ($subscriber->trashed())
                    <span class="chip chip-neutral">Ended</span>
                    Subscription ended on {{ $subscriber->deleted_at->format('j M Y') }}.
                @else
                    <span class="chip chip-ok">Active</span>
                    Subscriber since {{ $subscriber->created_at?->format('j M Y') ?? 'unknown' }}.
                @endif
            </p>
        </div>
        <a href="{{ url('/customers') }}" class="btn">Back to customers</a>
    </div>

    <div class="detail-grid">
        <section class="card">
            <h2>Contact</h2>
            <dl class="facts">
                <div><dt>Phone</dt><dd class="mono">{{ $subscriber->phone ?: 'No phone' }}</dd></div>
                <div><dt>Building</dt><dd>{{ $subscriber->building }}</dd></div>
                <div><dt>Unit</dt><dd>{{ $subscriber->unit ?: '-' }}</dd></div>
            </dl>
        </section>

        <section class="card">
            <h2>Route</h2>
            <dl class="facts">
                <div><dt>Route</dt><dd>{{ $subscriber->route?->name ?? '-' }}</dd></div>
                <div>
                    <dt>Meter reader</dt>
                    <dd>
                        @if ($subscriber->route?->reader)
                            {{ $subscriber->route->reader->name }}
                        @else
                            <span class="chip chip-warn">No reader</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </section>

        <section class="card">
            <h2>Billing</h2>
            <dl class="facts">
                <div>
                    <dt>Billing type</dt>
                    <dd>
                        @if ($subscriber->isMetered())
                            <span class="chip chip-info">Metered</span> pays by kWh used
                        @else
                            <span class="chip chip-neutral">Fixed</span> flat monthly amount
                        @endif
                    </dd>
                </div>
                <div><dt>Amperage</dt><dd class="mono">{{ $subscriber->amperage }} A</dd></div>
                @if ($subscriber->isMetered())
                    <div><dt>Meter number</dt><dd class="mono">{{ $subscriber->meter_number }}</dd></div>
                    <div><dt>Starting reading</dt><dd class="mono">{{ number_format((float) $subscriber->initial_reading, 1) }} kWh</dd></div>
                @else
                    <div><dt>Meter</dt><dd class="muted">No meter</dd></div>
                @endif
            </dl>
        </section>
    </div>

    <section class="card">
        <h2>Readings, bills and payments</h2>
        <div class="banner banner-info">
            History will appear here once the Readings, Billing and Payments pages are added by the rest of the team.
        </div>
    </section>
</div>
