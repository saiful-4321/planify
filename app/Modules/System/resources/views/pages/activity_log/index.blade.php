@extends("Main::layouts.app")

@section("content")
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.panel>
            <x-Main::premium.header
                title="Activity Log"
                subtitle="Track system changes and user actions">

                <div class="d-flex gap-2">
                    <x-Main::premium.buttons.filter width="450px">
                        @include('System::pages.activity_log.filter')
                    </x-Main::premium.buttons.filter>
                </div>
            </x-Main::premium.header>

            @if(request()->hasAny(['date_from', 'to_date', 'causer_id', 'log_name', 'subject_type', 'subject_id', 'description']))
            <x-Main::active-filters :url="route('dashboard.log.activity-log')">
                <x-Main::active-filter-item key="date_from" label="From" :value="request('date_from')" />
                <x-Main::active-filter-item key="to_date" label="To" :value="request('to_date')" />
                <x-Main::active-filter-item key="causer_id" label="User" :value="$users[request('causer_id')] ?? request('causer_id')" />
                <x-Main::active-filter-item key="log_name" label="Type" :value="request('log_name')" />
                <x-Main::active-filter-item key="subject_type" label="Model" :value="request('subject_type')" />
                <x-Main::active-filter-item key="subject_id" label="ID" :value="request('subject_id')" />
                <x-Main::active-filter-item key="description" label="Desc" :value="request('description')" />
            </x-Main::active-filters>
            @endif

            <x-Main::premium.table>
                <x-slot name="header">
                    <th style="width: 70px;">#</th>
                    <th>User & Date</th>
                    <th>Activity & Subject</th>
                    <th>Changes & Details</th>
                </x-slot>

                @if ($result->count())
                @php $i = $result->firstItem() ?? 0 @endphp
                @foreach ($result as $log)
                <tr>
                    <td>
                        <div class="avatar-xs">
                            <span class="avatar-title rounded-circle bg-light text-dark font-weight-bold font-size-12 border">
                                {{ $i++ }}
                            </span>
                        </div>
                    </td>
                    <td class="w-25">
                        <h5 class="font-size-14 mb-1"><a href="javascript: void(0);" class="text-dark fw-bold">{!! getLogUser($log->causer_type, $log->causer_id) !!}</a></h5>
                        <p class="text-muted mb-0 font-size-12">
                            <i class="bx bx-time-five me-1"></i>{{ $log->created_at->format("d M, Y h:i A") }}
                        </p>
                        <div class="mt-1">
                            {!! getLogProperties($log->properties, "agent") !!}
                        </div>
                    </td>
                    <td>
                        @php
                        $badgeClass = 'bg-soft-primary text-primary';
                        $icon = 'bx-edit';
                        if ($log->log_name == 'CREATED') {
                        $badgeClass = 'bg-soft-success text-success';
                        $icon = 'bx-plus-circle';
                        } elseif ($log->log_name == 'DELETED') {
                        $badgeClass = 'bg-soft-danger text-danger';
                        $icon = 'bx-trash';
                        }
                        @endphp
                        <div class="d-flex align-items-start">
                            <div class="font-size-20 me-2 mt-1">
                                <i class="bx {{ $icon }} {{ str_replace('bg-soft-', 'text-', $badgeClass) }}"></i>
                            </div>
                            <div>
                                <div class="mb-1">
                                    <span class="badge {{ $badgeClass }} font-size-12">{{ $log->log_name }}</span>
                                </div>
                                <span class="text-muted font-size-13">{{ $log->description }}</span>
                                <div class="d-flex align-items-center text-muted font-size-12 mt-1">
                                    <span class="me-1">Subject:</span>
                                    <span class="fw-bold text-dark">{{ class_basename($log->subject_type) ?? "N/A" }}</span>
                                    <span class="ms-1">(ID: {{ $log->subject_id ?? "-" }})</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td style="white-space: normal" class="w-50">
                        <div class="activity-details small text-muted">
                            {!! getLogProperties($log->properties, "data") !!}
                        </div>
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="4" class="text-center p-5">
                        <div class="text-center">
                            <div class="avatar-md mx-auto mb-3">
                                <div class="avatar-title rounded-circle bg-light">
                                    <i class="bx bx-search-alt font-size-24 text-muted"></i>
                                </div>
                            </div>
                            <h5 class="text-muted">No activity logs found</h5>
                        </div>
                    </td>
                </tr>
                @endif
            </x-Main::premium.table>
        </x-Main::premium.panel>

        @if (!empty($result->count()))
        <div class="d-flex justify-content-end mt-3">
            {!! $result->appends(request()->all())->links() !!}
        </div>
        @endif
    </div>
</div>
@endsection
