@extends('Main::widgets.modal.ajaxify-modal', ['data' => $data ?? ''])

@section('form')
<div class="row p-2">
    <input type="hidden" name="id" value="{{ auth()->user()->id }}">

    <div class="col-md-12 mb-3">
        <x-Main::premium.form.input
            name="name"
            label="Full Name"
            placeholder="Enter full name"
            value="{{ $data->item->name }}"
            required="true" />
    </div>

    <div class="col-md-6 mb-3">
        <x-Main::premium.form.input
            name="email"
            label="Email Address"
            placeholder="Enter email address"
            value="{{ $data->item->email }}"
            required="true"
            :readonly="!empty($data->item->id)" />
    </div>

    <div class="col-md-6 mb-3">
        <x-Main::premium.form.input
            name="mobile"
            label="Mobile Number"
            placeholder="Enter mobile number"
            value="{{ $data->item->mobile }}"
            required="true" />
    </div>

    <div class="col-md-6 mb-3">
        <x-Main::premium.form.input
            name="nid"
            label="National ID (NID)"
            placeholder="Enter NID number"
            value="{{ $data->item->nid }}"
            required="true" />
    </div>

    <div class="col-md-6 mb-3">
        <x-Main::premium.form.input
            name="date_of_birth"
            label="Date of Birth"
            placeholder="YYYY-MM-DD"
            value="{{ $data->item->date_of_birth }}"
            required="true"
            inputClass="datepicker"
            autocomplete="off" />
    </div>
</div>

{{-- reload scripts for dynamic content  --}}
<script src="{{ asset('assets/js/common.js') }}"></script>
@endsection