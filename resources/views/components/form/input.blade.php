{{--
    One labelled text field with its short guideline underneath (NFR-05) and the validation error when there is one.
    Any other attribute (required, minlength, autocomplete, pattern, autofocus…) goes straight onto the <input>.
--}}
@props(['name', 'label', 'hint', 'type' => 'text', 'value' => null])

<div>
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if ($value !== null) value="{{ $value }}" @endif {{ $attributes->merge(['class' => 'input peer']) }}>
    <p class="hint peer-user-invalid:text-red-600">{{ $hint }}</p>
    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
