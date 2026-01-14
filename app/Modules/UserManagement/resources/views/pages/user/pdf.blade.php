@extends('Main::layouts.pdf')

@section('content')
@include('UserManagement::pages.user.list-table', ['result' => $data, 'isPdf' => true])
@endsection