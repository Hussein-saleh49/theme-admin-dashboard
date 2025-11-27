@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success alert-dismissible fade show d-flex align-items-center']) }}>
        <i class="fe fe-check-circle mr-2"></i>
        <span>{{ $status }}</span>

        <button type="button" class="close ml-auto" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif
