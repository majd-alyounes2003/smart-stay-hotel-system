@if(session('success') || session('error'))
    <div class="flash-toast {{ session('error') ? 'is-error' : '' }}" role="status" aria-live="polite" data-autohide>
        <i class="bi {{ session('error') ? 'bi-exclamation-circle' : 'bi-check2-circle' }}"></i>
        <div>{{ flash_t(session('success') ?? session('error')) }}</div>
        <button type="button" class="flash-close" data-dismiss-flash {{ ta('aria-label', 'common.close') }}><i class="bi bi-x-lg"></i></button>
    </div>
@endif
@if($errors->any() && ! trim($__env->yieldContent('inline_errors')))
    <div class="container-xxl pt-4">
        <div class="alert alert-lux alert-danger-lux" role="alert">
            <i class="bi bi-exclamation-triangle"></i>
            <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        </div>
    </div>
@endif
