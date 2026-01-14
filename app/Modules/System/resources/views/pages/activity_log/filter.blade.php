{!! Form::model(request()->all(), ['method' => 'get', 'class' => 'p-3']) !!}

<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Action By</label>
    {!! Form::select('causer_id', $users, null, ['class' => 'form-select form-select-sm shadow-none border-gray-200', 'placeholder' => 'All Users']) !!}
</div>

<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Log Type</label>
    {!! Form::select('log_name', $logNames ?? [], null, ['class' => 'form-select form-select-sm shadow-none border-gray-200', 'placeholder' => 'All Types']) !!}
</div>

<div class="row g-2 mb-3">
    <div class="col-6">
        <label class="form-label text-muted small fw-bold text-uppercase mb-1">From</label>
        {!! Form::date('date_from', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200']) !!}
    </div>
    <div class="col-6">
        <label class="form-label text-muted small fw-bold text-uppercase mb-1">To</label>
        {!! Form::date('to_date', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200']) !!}
    </div>
</div>

<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Subject</label>
    {!! Form::text('subject_type', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200 mb-2', 'placeholder' => 'Model (e.g. User)']) !!}
    {!! Form::text('subject_id', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200', 'placeholder' => 'ID (e.g. 123)']) !!}
</div>

<div class="mb-3">
    <label class="form-label text-muted small fw-bold text-uppercase mb-1">Description</label>
    {!! Form::text('description', null, ['class' => 'form-control form-control-sm shadow-none border-gray-200', 'placeholder' => 'Search description...']) !!}
</div>

<hr class="dropdown-divider my-3">

<div class="d-flex gap-2">
    {!! Form::button('Filter', ['type' => 'submit', 'class' => 'btn btn-black btn-sm w-100']) !!}

    @if(request()->anyFilled(['date_from', 'to_date', 'causer_id', 'log_name', 'subject_type', 'subject_id', 'description']))
    <a href="{{ route('dashboard.log.activity-log') }}" class="btn btn-light btn-sm w-100 border">Reset</a>
    @else
    <button type="button" class="btn btn-light btn-sm w-100 border" disabled>Reset</button>
    @endif
</div>
{!! Form::close() !!}