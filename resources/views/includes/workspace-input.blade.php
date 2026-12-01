<div class="workspace-field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input class="workspace-input" id="{{ $name }}" name="{{ $name }}" type="{{ $type ?? 'text' }}"
        @if (!in_array($type ?? 'text', ['file', 'password'])) value="{{ old($name, $value ?? '') }}" @endif
        @if ($required ?? false) required @endif
        @if (isset($autocomplete)) autocomplete="{{ $autocomplete }}" @endif
        @if (isset($accept)) accept="{{ $accept }}" @endif
        @if (isset($minlength)) minlength="{{ $minlength }}" @endif
        @if (isset($maxlength)) maxlength="{{ $maxlength }}" @endif
        @error($name) aria-invalid="true" @enderror>
</div>
