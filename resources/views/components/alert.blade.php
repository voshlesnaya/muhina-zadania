
@session('info')
<div class="p-4 mb-4 text-sm text-fg-brand-strong rounded-base bg-brand-softer" role="alert">
  <span class="font-medium">{{$value}}</span> 
</div>
@endsession
@session('x-input-error')
<div class="p-4 mb-4 text-sm text-fg-danger-strong rounded-base bg-danger-soft" role="alert">
  <span class="font-medium">{{$value}}</span> 
</div>
@endsession
@session('success')
<div class="p-4 mb-4 text-sm text-fg-success-strong rounded-base bg-success-soft" role="alert">
  <span class="font-medium">{{$value}}</span> 
</div>
@endsession
@session('warning')
<div class="p-4 mb-4 text-sm text-fg-warning rounded-base bg-warning-soft" role="alert">
  <span class="font-medium">{{$value}}</span> 
</div>
@endsession

