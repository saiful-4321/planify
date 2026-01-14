@extends('Main::layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome Message -->
<div class="row">
    <div class="col-12">
        <div class="card" style="min-height: 500px; display: flex; align-items: center; justify-content: center; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <div class="card-body text-center">
                <div style="max-width: 600px; margin: 0 auto;">
                    <h1 class="display-4 mb-3" style="color: var(--gray-800); font-weight: 700; font-size: 2.5rem;">Welcome Back, {{ auth()->user()->name ?? 'Administrator' }}</h1>
                    <p class="lead" style="color: var(--gray-500); font-size: 1.1rem;">Your dashboard is being prepared. Check back soon!</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection