@props(['id', 'name', 'label', 'placeholder' => ''])

<div>
    <label class="form-label" for="{{ $id }}">
        {{ $label }}
    </label>

    <div class="input-group">

        <input class="form-control" id="{{ $id }}" name="{{ $name }}" type="password"
            placeholder="{{ $placeholder }}">

        <span class="input-group-text">
            <button class="bg-transparent border-0 p-0 link-secondary" type="button">

                <span class="toggle-password" data-target="{{ $id }}">

                    <i class="fa-solid fa-eye"></i>

                </span>

            </button>
        </span>

    </div>

    @error($name)
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
