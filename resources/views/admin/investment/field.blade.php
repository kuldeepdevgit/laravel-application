<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    @if (($type ?? 'text') === 'textarea')
        <textarea class="form-control" id="{{ $name }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" maxlength="{{ $max }}" required>{{ old($name, $setting->{$name}) }}</textarea>
    @else
        <input class="form-control" id="{{ $name }}" name="{{ $name }}" type="text" value="{{ old($name, $setting->{$name}) }}" maxlength="{{ $max }}" required>
    @endif
    @error($name)
        <p class="text-danger small mb-0">{{ $message }}</p>
    @enderror
</div>
