{{-- Top bar shared by every logged-in page: billing cycle + who is logged in. --}}
<header class="top">
  @if ($cycle ?? null)
    <span class="cycle"><span class="dot {{ $cycle['status'] === 'billed' ? 'ok' : 'warn' }}"></span>Cycle: {{ $cycle['period'] }} · {{ $cycle['status'] === 'billed' ? 'Billed' : 'Reading' }}</span>
  @else
    <span class="cycle"><span class="dot"></span>Cycle: no period yet</span>
  @endif
  @auth
    @php $me = auth()->user(); @endphp
    <div class="user">
      <div class="who" style="text-align:right">
        <b>{{ $me->name }}</b>
        <div class="muted small">{{ $me->getRoleNames()->map(fn ($r) => \App\Support\Roles::label($r))->implode(', ') }}</div>
      </div>
      <div class="av">{{ collect(explode(' ', $me->name))->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</div>
      <form method="POST" action="{{ route('logout') }}" style="margin-left:8px">
        @csrf
        <button type="submit" class="btn">Log out</button>
      </form>
    </div>
  @endauth
</header>
