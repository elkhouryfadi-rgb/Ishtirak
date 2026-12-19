@if(session('success'))
  <div aria-live="polite"><div class="toast">{{ session('success') }}</div></div>
@endif

{{-- Pages that show each error next to its field set @section('inline_errors') to skip this summary. --}}
@if($errors->any() && ! $__env->hasSection('inline_errors'))
  <div class="banner warn">
    <ul class="errors">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
