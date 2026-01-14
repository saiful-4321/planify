@php
$hasCheckbox = true; // Set to true for this table
@endphp

<x-Main::premium.table :has-checkbox="$hasCheckbox">
    <x-slot name="header">
        <th>Name</th>
        <th>Contact</th>
        <th>Status</th>
        <th>Role</th>
        <th>Date Added</th>
        @if(!($isPdf ?? false))
        <th class="text-end" style="padding-right: 24px;">Action</th>
        @endif
    </x-slot>

    @if(!empty($result))
    @foreach($result as $item)
    <tr>
        @if($hasCheckbox)
        <td style="padding-left: 24px;">
            <div class="form-check table-check custom-checkbox">
                <input type="checkbox" class="form-check-input" id="userCheck{{ $item->id }}">
                <label class="form-check-label" for="userCheck{{ $item->id }}"></label>
            </div>
        </td>
        @endif

        <td>
            <div class="d-flex align-items-center">
                <div class="avatar-xs me-3">
                    <span class="avatar-title rounded-circle bg-light text-dark font-weight-bold font-size-12 border">
                        {{ strtoupper(substr($item->name ?? 'U', 0, 1)) }}
                    </span>
                </div>
                <span style="font-weight: 500; color: #101828;">{{ $item->name ?? 'Unknown' }}</span>
            </div>
        </td>
        <td>
            <div style="font-size: 13px; color: #475467;">{{ $item->email ?? '-' }}</div>
            <div style="font-size: 13px; color: #98a2b3;">{{ $item->mobile ?? '' }}</div>
        </td>
        <td>
            <span class="status-dot {{ $item->status_class }}"></span>
            <span class="status-text">{{ $item->status }}</span>
        </td>
        <td>
            @foreach($item->getRoleNames() as $role)
            <span class="filter-tag">{{ $role }}</span>
            @endforeach
        </td>
        <td>
            <span style="color: #475467;">{{ $item->created_at->format('d M Y') }}</span>
        </td>

        @if(!($isPdf ?? false))
        <td class="text-end" style="padding-right: 24px;">
            <div class="d-flex justify-content-end gap-2">
                @can("user-update")
                <a class="action-icon" href="{{ route('dashboard.user.edit', $item->id) }}" title="Edit User">
                    <i class="bx bx-edit"></i>
                </a>
                @endcan

                @can("user-pretend-login")
                <a class="action-icon" href="javascript:void(0)" onclick="return pretendConfirm(this);" route="{{ route('dashboard.user.pretend-login', $item->id) }}" title="Login as User">
                    <i class="bx bx-log-in-circle"></i>
                </a>
                @endcan

                @can("user-delete")
                <a class="action-icon danger" href="javascript:void(0)" onclick="return deleteConfirm(this);" route="{{ route('dashboard.user.delete', $item->id) }}" title="Delete User">
                    <i class="bx bx-trash"></i>
                </a>
                @endcan
            </div>
        </td>
        @endif
    </tr>
    @endforeach
    @endif
</x-Main::premium.table>