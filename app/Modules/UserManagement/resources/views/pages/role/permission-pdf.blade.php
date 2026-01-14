@extends('Main::layouts.pdf')

@section('content')
@include('UserManagement::pages.role.permission-list-table', ['isPdf' => true])
@endsection