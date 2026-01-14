@extends("Main::layouts.app")

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.panel>

            <x-Main::premium.header
                title="Edit Role"
                subtitle="Update role and permissions">

                <x-Main::premium.button
                    href="{{ route('dashboard.role') }}"
                    variant="light"
                    icon="bx-arrow-back">
                    Back to List
                </x-Main::premium.button>
            </x-Main::premium.header>

            <div class="mt-4">
                {{ Form::open(['route' => 'dashboard.role.has-permission.update']) }}
                {{ Form::hidden('_method', 'put') }}
                {{ Form::hidden('id', $role->id) }}

                <div class="row mb-4">
                    <div class="col-md-6">
                        <x-Main::premium.form.input
                            name="name"
                            label="Role Name"
                            placeholder="Enter Role Name"
                            value="{{ $role->name ?? old('name') }}"
                            required="true" />
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <x-Main::premium.button type="submit" class="w-100" style="height: 48px;" variant="black" icon="bx-save">
                            Update Role
                        </x-Main::premium.button>
                    </div>
                </div>

                <div class="mb-3 border-bottom pb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="check_all" value="">
                        <label class="form-check-label fw-bold" for="check_all">
                            Select All Permissions
                        </label>
                    </div>
                </div>

                <div class="row">
                    @foreach($modules as $module => $permissions)
                    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 border shadow-sm">
                            <div class="card-header bg-light py-2">
                                <div class="form-check mb-0">
                                    <input class="form-check-input checkboxHeader" type="checkbox" name="checkboxHeader">
                                    <label class="form-check-label fw-bold text-uppercase small">
                                        {{ $module ?? 'General' }}
                                    </label>
                                </div>
                            </div>
                            <div class="card-body p-2 checkboxGroup">
                                <ul class="list-unstyled mb-0">
                                    @foreach($permissions as $permission)
                                    <li class="mb-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" id="checkbox_{{$permission->id}}" value="{{ $permission->name }}" {{ $permission->checked }}>
                                            <label class="form-check-label" for="checkbox_{{$permission->id}}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{ Form::close() }}
            </div>

        </x-Main::premium.panel>
    </div>
</div>
@endsection

@push("scripts")
<script>
    // Permission Selection Logic
    $(document).ready(function() {
        $("#check_all").on('change', function() {
            $("input:checkbox").prop('checked', $(this).prop("checked"));
        });

        $('input:checkbox').on('change', function() {
            if ($(this).prop("checked") == false) {
                $("#check_all").prop('checked', false);
            }

            if ($(this).hasClass('checkboxHeader')) {
                $(this).closest('.card').find(".checkboxGroup input:checkbox").prop('checked', $(this).prop("checked"));
            }

            // Logic to check header if all children are checked
            $('.checkboxGroup').each(function() {
                var total = $(this).find('input:checkbox').length;
                var checked = $(this).find('input:checkbox:checked').length;
                var headerCheckbox = $(this).closest('.card').find('input.checkboxHeader');

                if (total > 0 && total === checked) {
                    headerCheckbox.prop('checked', true);
                } else {
                    headerCheckbox.prop('checked', false);
                }
            });

            // Logic to check "Select All" if everything is checked
            if ($('input:checkbox:not(#check_all):checked').length == $('input:checkbox:not(#check_all)').length) {
                $("#check_all").prop('checked', true);
            }
        });

        // Initial State Check
        $('.checkboxGroup').each(function() {
            var total = $(this).find('input:checkbox').length;
            var checked = $(this).find('input:checkbox:checked').length;
            if (total > 0 && total === checked) {
                $(this).closest('.card').find('input.checkboxHeader').prop('checked', true);
            }
        });

        if ($('input:checkbox:not(#check_all):checked').length == $('input:checkbox:not(#check_all)').length) {
            $("#check_all").prop('checked', true);
        }
    });
</script>
@endpush