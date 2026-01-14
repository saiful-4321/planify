{!! Form::model(request()->all(), ['method' => 'get', 'route' => 'dashboard.role.permission', 'class' => 'p-3']) !!}

<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Search</label>
    {!! Form::text('name', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200', 'placeholder' => 'Permission Name']) !!}
</div>

<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Module</label>
    {!! Form::text('module', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200', 'placeholder' => 'Module Name']) !!}
</div>



<hr class="dropdown-divider my-3">

<div class="d-flex gap-2">
    {!! Form::button('Apply', ['type' => 'submit', 'name' => '_filter', 'class' => 'btn btn-black btn-sm w-100']) !!}
    <a href="{{ route('dashboard.role.permission') }}" class="btn btn-light btn-sm w-100 border">Reset</a>
</div>

{!! Form::close() !!}