@extends('Main::widgets.modal.ajaxify-modal', ['data' => $data ?? ''])

@section('form')
<div class="row">
    <div class="col-12 mb-3">
        <x-Main::premium.form.input
            name="name"
            label="Permission Name"
            placeholder="Enter Permission Name"
            value="{{ $data->item->name ?? old('name') }}"
            required="true" />
    </div>

    <div class="col-12 mb-3">
        <x-Main::premium.form.select
            name="module_id"
            label="Module"
            :options="$data->modules ?? []"
            selected="{{ $data->item->module_id ?? old('module_id') }}"
            placeholder="Select Module"
            required="true" />
    </div>
</div>
@endsection