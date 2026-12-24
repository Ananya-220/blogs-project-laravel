@props(['title', 'subtitle' => null, 'icon' => 'fa-solid fa-folder', 'color' => 'primary'])

<div class="card h-100 shadow-sm border-0 mt-2">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-start">

            <div class="d-flex align-items-center">

                <div class="rounded-circle bg-{{ $color }} bg-opacity-10 p-3 me-3">
                    <i class="{{ $icon }} fs-4 text-{{ $color }}"></i>
                </div>

                <div>
                    <h5 class="mb-1 fw-semibold text-primary">
                        {{ $title }}
                    </h5>

                    @if (!is_null($subtitle))
                        <small class="text-body-secondary">
                            {{ $subtitle }}
                        </small>
                    @endif
                </div>

            </div>

            @isset($actions)
                <div class="dropdown">

                    <button class="btn btn-sm rounded-circle" data-coreui-toggle="dropdown">

                        <i class="fa-solid fa-ellipsis-vertical text-black"></i>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">
                        {{ $actions }}
                    </ul>

                </div>
            @endisset

        </div>

    </div>
</div>
