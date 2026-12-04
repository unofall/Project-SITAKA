@php
    $f = \App\Support\PpdbForm::fields()[$name];
    $value = old($name, $default ?? null);
    $required = empty($optionalOverride) && str_starts_with($f['rules'], 'required|');
    $extra = $f['extra'];
@endphp
<div class="{{ $f['type'] === 'textarea' ? 'col-12' : 'col-md-6' }}" data-field="{{ $name }}">
    <label class="form-label fw-semibold small" for="{{ $name }}">{{ $f['label'] }} @if($required)<span class="text-danger">*</span>@endif</label>
    @if($f['type'] === 'select')
        <select id="{{ $name }}" name="{{ $name }}" class="form-select @error($name) is-invalid @enderror" @if($required) required @endif>
            <option value="">Pilih</option>
            @foreach($extra as $opt)<option value="{{ $opt }}" @selected((string)$value === $opt)>{{ $name === 'jenis_pendaftaran' ? ($opt === 'baru' ? 'Peserta baru' : 'Pindahan') : $opt }}</option>@endforeach
        </select>
    @elseif($f['type'] === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" rows="2" @if($required) required @endif>{{ $value }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $f['type'] }}" value="{{ $value }}" class="form-control @error($name) is-invalid @enderror" @if($required) required @endif @if($f['type'] === 'number') min="{{ $extra[0] }}" max="{{ $extra[1] }}" step="{{ $extra[2] }}" @endif @if(str_contains($f['rules'], 'digits:16')) inputmode="numeric" pattern="[0-9]{16}" maxlength="16" @endif>
    @endif
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
