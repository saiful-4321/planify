<x-Main::premium.modal
    :title="($data->method ?? '') . ' ' . ($data->page ?? '')"
    :size="$data->modal_size ?? ''">
    {!! Form::model($data->item ?? '', ['url' => $data->action ?? '', 'class' => 'dynamicModal', 'files'=> true]) !!}
    @if (!empty($data->method) && $data->method == 'Update')
    {{ Form::hidden('_method', 'PUT') }}
    @endif

    <div class="modal-body px-4 py-4">
        @yield('form')
    </div>

    <div class="modal-footer border-top-0 px-4 pb-4 pt-0 gap-2">
        @if(isset($data->modal_only) && $data->modal_only == true)
        <x-Main::premium.button
            type="button"
            variant="light"
            data-bs-dismiss="modal">
            {{ ucfirst(($data->button ?? 'Close')) }}
        </x-Main::premium.button>
        @else
        <x-Main::premium.button
            type="button"
            variant="light"
            data-bs-dismiss="modal">
            Cancel
        </x-Main::premium.button>

        <x-Main::premium.button
            type="submit"
            variant="black">
            {{ ucfirst(($data->button ?? ($data->method ?? 'Save'))) }}
        </x-Main::premium.button>
        @endif
    </div>
    {!! Form::close() !!}
</x-Main::premium.modal>

@once('scripts')
<script type="text/javascript">
    // ... (Keep existing script logic exactly as is, just compacted for the view) ...
    document.querySelector(".dynamicModal").addEventListener('submit', function(e) {
        e.preventDefault();

        var form = e.target;
        var formData = new FormData(form);

        // Remove existing error elements
        var errorElements = form.querySelectorAll('.invalid-feedback');
        errorElements.forEach(function(errorElement) {
            errorElement.remove();
        });

        var submitBtn = form.querySelector('button[type=submit]');
        var originalBtnContent = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Processing...';
        submitBtn.disabled = true;

        axios({
                method: form.method,
                url: form.action,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + '{{ auth()->user()->api_token ?? "" }}',
                },
            })
            .then(function(response) {
                var responseData = response.data;
                if (responseData.status) {
                    swalWithHtmlAlert('success', responseData.message);
                    setTimeout(function() {
                        if (responseData.redirect) window.location.href = responseData.redirect;
                        else window.location.reload();
                    }, 1000);
                } else {
                    swalWithHtmlAlert('error', responseData.message);
                    submitBtn.innerHTML = originalBtnContent;
                    submitBtn.disabled = false;
                }
            })
            .catch(function(xhr) {
                submitBtn.innerHTML = originalBtnContent;
                submitBtn.disabled = false;

                var res = xhr.response;
                if (res.status == 422) {
                    var errors = res.data.errors;
                    for (var name in errors) {
                        if (errors.hasOwnProperty(name)) {
                            var message = errors[name];
                            var fieldName = name.includes('.') ? name.split('.')[0] + '[' + name.split('.')[1] + ']' : name;
                            var fieldElement = form.querySelector('[name="' + fieldName + '"]');
                            if (fieldElement) {
                                var errorElement = document.createElement('div');
                                errorElement.classList.add('invalid-feedback', 'd-block'); // Ensure display block
                                errorElement.textContent = message;
                                fieldElement.parentNode.appendChild(errorElement);
                                fieldElement.classList.add('is-invalid');
                            } else {
                                swalWithHtmlAlert('warning', message);
                            }
                        }
                    }
                } else {
                    swalWithHtmlAlert('error', res.statusText || 'An error occurred');
                }
            });
    });
</script>
@endonce