{!! Form::model(request()->all(), ['method' => 'get', 'class' => 'p-3']) !!}
<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Status</label>
    {!! Form::select('status', $status, null, ['class' => 'form-select form-select-sm shadow-none border-gray-200', 'placeholder' => 'Any Status']) !!}
</div>

<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Role</label>
    {!! Form::select('role', $roles, null, ['class' => 'form-select form-select-sm shadow-none border-gray-200', 'placeholder' => 'Any Role']) !!}
</div>

<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Search</label>
    {!! Form::text('name', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200 mb-2', 'placeholder' => 'Name']) !!}
    {!! Form::text('email', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200 mb-2', 'placeholder' => 'Email']) !!}
    {!! Form::text('mobile', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200', 'placeholder' => 'Phone']) !!}
</div>

<hr class="dropdown-divider my-3">

<div class="d-flex gap-2">
    {!! Form::button('Apply', ['type' => 'submit', 'name' => '_filter', 'class' => 'btn btn-black btn-sm w-100']) !!}
    <a href="{{ url()->current() }}" class="btn btn-light btn-sm w-100 border">Reset</a>
</div>
{!! Form::close() !!}