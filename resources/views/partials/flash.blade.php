@if(session('success'))
  <div aria-live="polite"><div class="toast">{{ session('success') }}</div></div>
@endif

@if($errors->any())
  <div class="banner warn">
    <ul class="errors">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
