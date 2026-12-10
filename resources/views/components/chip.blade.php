{{-- <x-chip status="ok" label="Paid" />   status: ok | warn | bad | neu --}}
@props(['status' => 'neu', 'label' => ''])
<span {{ $attributes->merge(['class' => 'chip ' . $status]) }}>{{ $label }}</span>
