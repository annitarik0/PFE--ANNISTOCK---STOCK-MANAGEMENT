@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false])
@php($id = $attributes->get('id', 'f-' . str_replace(['[', ']'], '-', $name)))
<div>
    <label for="{{ $id }}" class="label">{{ $label }}@if ($required)<span class="text-accent" aria-hidden="true"> *</span>@endif</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}"
        @if ($required) required @endif
        @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @elseif($hint) aria-describedby="{{ $id }}-hint" @enderror
        {{ $attributes->except('id')->merge(['class' => 'input' . ($errors->has($name) ? ' input-error' : '')]) }}>
    @error($name)<p id="{{ $id }}-error" class="field-error">{{ $message }}</p>@elseif ($hint)<p id="{{ $id }}-hint" class="hint">{{ $hint }}</p>@enderror
</div>
