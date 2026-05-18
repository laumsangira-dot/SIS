@props(['disabled' => false, 'label' => null, 'error' => null])

<div class="w-full">
    @if($label)
        <label class="block text-sm font-medium text-navy mb-1" for="{{ $attributes->get('id') }}">
            {{ $label }}
        </label>
    @endif
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full rounded-md border border-border px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:bg-gray-100 disabled:text-gray-500']) !!}>
    @if($error)
        <p class="mt-1 text-sm text-danger">{{ $error }}</p>
    @endif
</div>
