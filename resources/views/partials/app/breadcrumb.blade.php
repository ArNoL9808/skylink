<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">{{ $breadscrumb[0]->name }}</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="{{ $breadscrumb[0]->url }}"><i class="bx bx-home-alt"></i></a></li>
                @foreach (array_slice($breadscrumb, 1) as $breadcrumb)
                    @if ($breadcrumb->current)
                        <li class="breadcrumb-item text-sm text-dark active">
                            {{ $breadcrumb->name }}
                        </li>
                    @else
                        <li class="breadcrumb-item text-sm">
                            <a href="{{ $breadcrumb->url }}">
                                {{ $breadcrumb->name }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ol>
        </nav>
    </div>
</div>
