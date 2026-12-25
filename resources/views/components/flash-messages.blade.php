@if(session('success'))
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="rounded-md bg-success-container border border-success/30 px-4 py-3 text-on-success-container font-body text-body-md flex items-center justify-between gap-3">
      <span>{{ session('success') }}</span>
    </div>
  </div>
@endif

@if(session('error'))
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="rounded-md bg-error-container border border-error/30 px-4 py-3 text-on-error-container font-body text-body-md">
      <span>{{ session('error') }}</span>
    </div>
  </div>
@endif

@if(session('status'))
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="rounded-md bg-secondary-container border border-gold/40 px-4 py-3 text-on-secondary-container font-body text-body-md">
      <span>{{ session('status') }}</span>
    </div>
  </div>
@endif

@if($errors->any())
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
    <div class="rounded-md bg-error-container border border-error/30 px-4 py-3 text-on-error-container font-body text-body-sm">
      <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  </div>
@endif
