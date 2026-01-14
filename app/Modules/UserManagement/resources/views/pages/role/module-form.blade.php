@extends('Main::widgets.modal.ajaxify-modal', ['data' => $data ?? ''])

@section('form')
<div class="row">
    <div class="col-12 mb-3">
        <x-Main::premium.form.input
            name="name"
            label="Module Name"
            placeholder="Enter Module Name"
            value="{{ $data->item->name ?? old('name') }}"
            required="true" />
    </div>

    @if(!empty($data->item))
    <div class="col-12 mb-3">
        <x-Main::premium.form.select
            name="status"
            label="Status"
            :options="['1'=>'Active', '0'=>'Inactive']"
            selected="{{ $data->item->status ?? old('status') }}"
            required="true" />
    </div>
    @endif
</div>
@endsection