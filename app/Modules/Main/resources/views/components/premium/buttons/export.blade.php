@props(['route'])

<div class="btn-group">
    <button type="button" class="btn btn-black d-flex align-items-center dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bx bx-export me-2"></i> Exports
    </button>
    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-1">
        <li><a class="dropdown-item py-2 small" href="{{ route($route, array_merge(request()->query(), ['format' => 'xlsx'])) }}">Excel</a></li>
        <li><a class="dropdown-item py-2 small" href="{{ route($route, array_merge(request()->query(), ['format' => 'csv'])) }}">CSV</a></li>
        <li><a class="dropdown-item py-2 small" href="{{ route($route, array_merge(request()->query(), ['format' => 'pdf'])) }}">PDF</a></li>
    </ul>
</div>