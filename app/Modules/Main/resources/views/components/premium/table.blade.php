@props(['hasCheckbox' => false])

<table class="table-clean">
    @if(isset($header) && $header->isNotEmpty() || $hasCheckbox)
    <thead>
        <tr>
            @if($hasCheckbox)
            <th style="width: 40px; padding-left: 24px;">
                <div class="form-check table-check custom-checkbox">
                    <input type="checkbox" class="form-check-input" id="checkAll">
                    <label class="form-check-label" for="checkAll"></label>
                </div>
            </th>
            @endif
            @if(isset($header))
            {{ $header }}
            @endif
        </tr>
    </thead>
    @endif
    <tbody>
        {{ $slot }}
    </tbody>
</table>