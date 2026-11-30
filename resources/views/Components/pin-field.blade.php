@props([
    'name'      => 'password',
    'label'     => 'SENHA',
    'length'    => 6,
    'autofocus' => false,
    'hint'      => true,
])

<div class="field @error($name) has-error @enderror">
    
    <label for="{{ $name }}-1">{{ $label }}</label>
    <div class="pin" data-pin data-length="{{ $length }}" role="group" aria-label="{{ $label }}">
        <input type="hidden" name="{{ $name }}" data-pin-value>
        @for ($i = 1; $i <= $length; $i++)
            <input type="password" id="{{ $name }}-{{ $i }}" class="pin-box" maxlength="1" autocomplete="off" aria-label="Caractere {{ $i }} de {{ $length }}"  @if ($autofocus && $i === 1) autofocus @endif>
        @endfor
    </div>

    @if ($hint)
        <small class="pin-hint">{{ $length }} caracteres: números e símbolos, sem letras.</small>
    @endif

    @error($name) <span class="erro">{{ $message }}</span> @enderror
</div>