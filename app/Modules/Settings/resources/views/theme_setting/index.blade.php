@extends('Main::layouts.app')

@section('title', 'Theme Settings')

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.header
            title="Theme Customization"
            subtitle="Personalize your workspace with custom colors and layouts">
            <form action="{{ route('dashboard.settings.theme.reset') }}" method="POST" onsubmit="return confirm('Are you sure you want to reset to default settings?');">
                @csrf
                <x-Main::premium.button type="submit" variant="danger" size="sm" icon="bx-refresh">
                    Reset to Default
                </x-Main::premium.button>
            </form>
        </x-Main::premium.header>

        <x-Main::premium.panel>
            <div class="p-4">
                <!-- Wizard Progress -->
                <div class="wizard-progress mb-5 position-relative">
                    <div class="progress bg-light" style="height: 4px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 25%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <ul class="nav justify-content-between position-absolute w-100 top-0 start-0" style="margin-top: -14px;">
                        <li class="nav-item step-indicator active cursor-pointer" data-step="1">
                            <div class="d-flex flex-column align-items-center">
                                <span class="avatar-sm rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold mb-2 status-icon" style="width: 32px; height: 32px; border: 4px solid #fff;">1</span>
                                <span class="small fw-bold text-primary status-text">Presets</span>
                            </div>
                        </li>
                        <li class="nav-item step-indicator cursor-pointer" data-step="2">
                            <div class="d-flex flex-column align-items-center">
                                <span class="avatar-sm rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center fw-bold mb-2 status-icon" style="width: 32px; height: 32px; border: 4px solid #fff;">2</span>
                                <span class="small fw-medium text-muted status-text">Layout</span>
                            </div>
                        </li>
                        <li class="nav-item step-indicator cursor-pointer" data-step="3">
                            <div class="d-flex flex-column align-items-center">
                                <span class="avatar-sm rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center fw-bold mb-2 status-icon" style="width: 32px; height: 32px; border: 4px solid #fff;">3</span>
                                <span class="small fw-medium text-muted status-text">Sidebar</span>
                            </div>
                        </li>
                        <li class="nav-item step-indicator cursor-pointer" data-step="4">
                            <div class="d-flex flex-column align-items-center">
                                <span class="avatar-sm rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center fw-bold mb-2 status-icon" style="width: 32px; height: 32px; border: 4px solid #fff;">4</span>
                                <span class="small fw-medium text-muted status-text">Style</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <form action="{{ route('dashboard.settings.theme.update') }}" method="POST" id="themeSettingsForm" class="mt-5 pt-3">
                    @csrf

                    <!-- Step 1: Presets & Mode -->
                    <div class="wizard-step" id="step-1">
                        <div class="text-center mb-5">
                            <h4 class="mb-2">Choose a Preset</h4>
                            <p class="text-muted">Select a pre-designed theme or start with a base to customize.</p>
                        </div>

                        <div class="row g-3 justify-content-center mb-5">
                            <div class="col-lg-10">
                                <div class="row g-3" id="preset-container">
                                    <!-- Standard Presets -->
                                    <div class="col-6 col-md-3">
                                        <div class="theme-preset card h-100 cursor-pointer border user-select-none hover-shadow transition-all" onclick="applyPreset('light')" data-preset="light">
                                            <div class="card-body p-2 text-center">
                                                <div class="preset-preview rounded mb-2 bg-light border" style="height: 60px;"></div>
                                                <span class="fw-medium small">Light</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="theme-preset card h-100 cursor-pointer border user-select-none hover-shadow transition-all" onclick="applyPreset('dark')" data-preset="dark">
                                            <div class="card-body p-2 text-center">
                                                <div class="preset-preview rounded mb-2 bg-dark" style="height: 60px;"></div>
                                                <span class="fw-medium small">Dark</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="theme-preset card h-100 cursor-pointer border user-select-none hover-shadow transition-all" onclick="applyPreset('blue')" data-preset="blue">
                                            <div class="card-body p-2 text-center">
                                                <div class="preset-preview rounded mb-2" style="height: 60px; background: #2c3e50;"></div>
                                                <span class="fw-medium small">Blue</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="theme-preset card h-100 cursor-pointer border user-select-none hover-shadow transition-all" onclick="applyPreset('purple')" data-preset="purple">
                                            <div class="card-body p-2 text-center">
                                                <div class="preset-preview rounded mb-2" style="height: 60px; background: #6f42c1;"></div>
                                                <span class="fw-medium small">Purple</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gradient Presets -->
                                    <div class="col-6 col-md-3">
                                        <div class="theme-preset card h-100 cursor-pointer border user-select-none hover-shadow transition-all" onclick="applyPreset('midnight')" data-preset="midnight">
                                            <div class="card-body p-2 text-center">
                                                <div class="preset-preview rounded mb-2" style="height: 60px; background: linear-gradient(to right, #2c3e50, #4ca1af);"></div>
                                                <span class="fw-medium small">Midnight</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="theme-preset card h-100 cursor-pointer border user-select-none hover-shadow transition-all" onclick="applyPreset('sunset')" data-preset="sunset">
                                            <div class="card-body p-2 text-center">
                                                <div class="preset-preview rounded mb-2" style="height: 60px; background: linear-gradient(to right, #ff512f, #dd2476);"></div>
                                                <span class="fw-medium small">Sunset</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="theme-preset card h-100 cursor-pointer border user-select-none hover-shadow transition-all" onclick="applyPreset('ocean')" data-preset="ocean">
                                            <div class="card-body p-2 text-center">
                                                <div class="preset-preview rounded mb-2" style="height: 60px; background: linear-gradient(to right, #1cb5e0, #000046);"></div>
                                                <span class="fw-medium small">Ocean</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Custom -->
                                    <div class="col-6 col-md-3">
                                        <div class="theme-preset card h-100 cursor-pointer border user-select-none hover-shadow transition-all" data-bs-toggle="modal" data-bs-target="#customThemeModal">
                                            <div class="card-body p-2 text-center">
                                                <div class="preset-preview rounded mb-2 bg-light border d-flex align-items-center justify-content-center" style="height: 60px;">
                                                    <i class="bx bx-plus font-size-24 text-muted"></i>
                                                </div>
                                                <span class="fw-medium small">Create Custom</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-lg-6">
                                <div class="card border-0 bg-light">
                                    <div class="card-body p-3">
                                        <h6 class="mb-3 text-center">Base Layout Mode</h6>
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="layout_mode" id="layout_mode_light" value="light" {{ old('layout_mode', $setting->layout_mode) == 'light' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-white w-100 border p-3 d-flex flex-column align-items-center gap-2 bg-white" for="layout_mode_light">
                                                    <i class="bx bx-sun fs-2 text-warning"></i>
                                                    <span class="fw-medium">Light Mode</span>
                                                </label>
                                            </div>
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="layout_mode" id="layout_mode_dark" value="dark" {{ old('layout_mode', $setting->layout_mode) == 'dark' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-white w-100 border p-3 d-flex flex-column align-items-center gap-2 bg-white" for="layout_mode_dark">
                                                    <i class="bx bx-moon fs-2 text-secondary"></i>
                                                    <span class="fw-medium">Dark Mode</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Input to store custom gradient strings -->
                    <input type="hidden" id="sidebar_gradient_val" name="sidebar_custom_color" value="{{ old('sidebar_custom_color', $setting->sidebar_custom_color ?? '#2c3e50') }}">
                    <input type="hidden" id="topbar_gradient_val" name="topbar_custom_color" value="{{ old('topbar_custom_color', $setting->topbar_custom_color ?? '#ffffff') }}">
                    <input type="hidden" id="footer_gradient_val" name="footer_custom_color" value="{{ old('footer_custom_color', $setting->footer_custom_color ?? '#ffffff') }}">
                    <input type="hidden" id="body_gradient_val" name="body_custom_color" value="{{ old('body_custom_color', $setting->body_custom_color ?? '#f8f8fb') }}">

                    <!-- Step 2: Layout Options -->
                    <div class="wizard-step d-none" id="step-2">
                        <div class="text-center mb-5">
                            <h4 class="mb-2">Layout Configuration</h4>
                            <p class="text-muted">Customize structure, width, and behavior.</p>
                        </div>

                        <div class="row g-4 justify-content-center">
                            <div class="col-lg-8">
                                <div class="row g-4">
                                    <!-- Layout Type -->
                                    <div class="col-md-12">
                                        <div class="card border">
                                            <div class="card-header bg-transparent border-bottom-0 pt-3">
                                                <h6 class="mb-0">Navigation Type</h6>
                                            </div>
                                            <div class="card-body pt-0 pb-3">
                                                <div class="row g-3">
                                                    <div class="col-6">
                                                        <input type="radio" class="btn-check" name="layout_type" id="layout_vertical" value="vertical" {{ old('layout_type', $setting->layout_type) == 'vertical' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2 p-3 text-dark border" for="layout_vertical">
                                                            <i class="bx bx-sidebar fs-4 text-muted"></i> Vertical
                                                        </label>
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="radio" class="btn-check" name="layout_type" id="layout_horizontal" value="horizontal" {{ old('layout_type', $setting->layout_type) == 'horizontal' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2 p-3 text-dark border" for="layout_horizontal">
                                                            <i class="bx bx-layout fs-4 text-muted"></i> Horizontal
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Layout Width -->
                                    <div class="col-md-6">
                                        <div class="card border h-100">
                                            <div class="card-header bg-transparent border-bottom-0 pt-3">
                                                <h6 class="mb-0">Content Width</h6>
                                            </div>
                                            <div class="card-body pt-0 pb-3">
                                                <div class="d-flex flex-column gap-2">
                                                    <div>
                                                        <input type="radio" class="btn-check" name="layout_width" id="layout_width_fluid" value="fluid" {{ old('layout_width', $setting->layout_width) == 'fluid' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-light w-100 text-start text-dark border px-3 py-2" for="layout_width_fluid">
                                                            <span class="d-flex align-items-center justify-content-between">
                                                                Fluid (Full Width)
                                                                <i class="bx bx-check-circle fs-5 check-icon"></i>
                                                            </span>
                                                        </label>
                                                    </div>
                                                    <div>
                                                        <input type="radio" class="btn-check" name="layout_width" id="layout_width_boxed" value="boxed" {{ old('layout_width', $setting->layout_width) == 'boxed' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-light w-100 text-start text-dark border px-3 py-2" for="layout_width_boxed">
                                                            <span class="d-flex align-items-center justify-content-between">
                                                                Boxed (Centered)
                                                                <i class="bx bx-check-circle fs-5 check-icon"></i>
                                                            </span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Layout Position -->
                                    <div class="col-md-6">
                                        <div class="card border h-100">
                                            <div class="card-header bg-transparent border-bottom-0 pt-3">
                                                <h6 class="mb-0">Scrolling Behavior</h6>
                                            </div>
                                            <div class="card-body pt-0 pb-3">
                                                <div class="d-flex flex-column gap-2">
                                                    <div>
                                                        <input type="radio" class="btn-check" name="layout_position" id="layout_fixed" value="fixed" {{ old('layout_position', $setting->layout_position) == 'fixed' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-light w-100 text-start text-dark border px-3 py-2" for="layout_fixed">
                                                            <span class="d-flex align-items-center justify-content-between">
                                                                Fixed Header/Sidebar
                                                                <i class="bx bx-check-circle fs-5 check-icon"></i>
                                                            </span>
                                                        </label>
                                                    </div>
                                                    <div>
                                                        <input type="radio" class="btn-check" name="layout_position" id="layout_scrollable" value="scrollable" {{ old('layout_position', $setting->layout_position) == 'scrollable' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-light w-100 text-start text-dark border px-3 py-2" for="layout_scrollable">
                                                            <span class="d-flex align-items-center justify-content-between">
                                                                Scrollable
                                                                <i class="bx bx-check-circle fs-5 check-icon"></i>
                                                            </span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Sidebar & Topbar -->
                    <div class="wizard-step d-none" id="step-3">
                        <div class="text-center mb-5">
                            <h4 class="mb-2">Sidebar & Topbar</h4>
                            <p class="text-muted">Customize the navigational elements.</p>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <!-- Sidebar -->
                                <div class="card border mb-4">
                                    <div class="card-header bg-transparent">
                                        <h5 class="card-title mb-0">Sidebar Styles</h5>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="mb-3 text-muted text-uppercase font-size-11">Color Scheme</h6>
                                        <div class="row g-3 mb-4">
                                            <div class="col-3">
                                                <input type="radio" class="btn-check" name="sidebar_color" id="sidebar_light" value="light" {{ old('sidebar_color', $setting->sidebar_color) == 'light' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="sidebar_light">Light</label>
                                            </div>
                                            <div class="col-3">
                                                <input type="radio" class="btn-check" name="sidebar_color" id="sidebar_dark" value="dark" {{ old('sidebar_color', $setting->sidebar_color) == 'dark' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="sidebar_dark">Dark</label>
                                            </div>
                                            <div class="col-3">
                                                <input type="radio" class="btn-check" name="sidebar_color" id="sidebar_brand" value="brand" {{ old('sidebar_color', $setting->sidebar_color) == 'brand' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="sidebar_brand">Brand</label>
                                            </div>
                                            <div class="col-3">
                                                <input type="radio" class="btn-check" name="sidebar_color" id="sidebar_custom" value="custom" {{ old('sidebar_color', $setting->sidebar_color) == 'custom' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="sidebar_custom">Custom</label>
                                            </div>
                                        </div>

                                        <h6 class="mb-3 text-muted text-uppercase font-size-11">Size</h6>
                                        <div class="row g-3">
                                            <div class="col-md-12">
                                                <select class="form-select" id="sidebar_size" name="sidebar_size">
                                                    <option value="lg" {{ old('sidebar_size', $setting->sidebar_size) == 'lg' ? 'selected' : '' }}>Default (Large)</option>
                                                    <option value="md" {{ old('sidebar_size', $setting->sidebar_size) == 'md' ? 'selected' : '' }}>Compact (Medium)</option>
                                                    <option value="sm" {{ old('sidebar_size', $setting->sidebar_size) == 'sm' ? 'selected' : '' }}>Icon View (Small)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Topbar -->
                                <div class="card border">
                                    <div class="card-header bg-transparent">
                                        <h5 class="card-title mb-0">Topbar Styles</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="topbar_color" id="topbar_light" value="light" {{ old('topbar_color', $setting->topbar_color) == 'light' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="topbar_light">Light</label>
                                            </div>
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="topbar_color" id="topbar_dark" value="dark" {{ old('topbar_color', $setting->topbar_color) == 'dark' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="topbar_dark">Dark</label>
                                            </div>
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="topbar_color" id="topbar_custom" value="custom" {{ old('topbar_color', $setting->topbar_color) == 'custom' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="topbar_custom">Custom</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Footer & Custom Colors -->
                    <div class="wizard-step d-none" id="step-4">
                        <div class="text-center mb-5">
                            <h4 class="mb-2">Detailed Styling</h4>
                            <p class="text-muted">Fine-tune colors and additional elements.</p>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <!-- Footer -->
                                <div class="card border mb-4">
                                    <div class="card-header bg-transparent d-flex align-items-center justify-content-between">
                                        <h5 class="card-title mb-0">Footer</h5>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="footer_enabled" name="footer_enabled" value="1" {{ old('footer_enabled', $setting->footer_enabled ?? 1) == 1 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                    <div class="card-body" id="footer_color_section">
                                        <div class="row g-3">
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="footer_color" id="footer_light" value="light" {{ old('footer_color', $setting->footer_color ?? 'light') == 'light' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="footer_light">Light</label>
                                            </div>
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="footer_color" id="footer_dark" value="dark" {{ old('footer_color', $setting->footer_color) == 'dark' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="footer_dark">Dark</label>
                                            </div>
                                            <div class="col-4">
                                                <input type="radio" class="btn-check" name="footer_color" id="footer_custom" value="custom" {{ old('footer_color', $setting->footer_color) == 'custom' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="footer_custom">Custom</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Background -->
                                <div class="card border mb-4">
                                    <div class="card-header bg-transparent">
                                        <h5 class="card-title mb-0">Page Background</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="body_color" id="body_default" value="default" {{ old('body_color', $setting->body_color ?? 'default') == 'default' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="body_default">Default</label>
                                            </div>
                                            <div class="col-6">
                                                <input type="radio" class="btn-check" name="body_color" id="body_custom" value="custom" {{ old('body_color', $setting->body_color) == 'custom' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-light w-100 border p-2 text-dark" for="body_custom">Custom</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Custom Pickers -->
                                <div class="card border border-primary bg-soft-primary">
                                    <div class="card-body">
                                        <h6 class="mb-3 text-primary"><i class="bx bx-palette me-1"></i> Custom Color Overrides</h6>
                                        <p class="text-muted font-size-12 mb-3">These will be active when "Custom" is selected in the sections above.</p>
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label for="sidebar_color_picker" class="form-label font-size-12 fw-bold">Sidebar</label>
                                                <input type="color" class="form-control form-control-color w-100" id="sidebar_color_picker" value="{{ $setting->sidebar_custom_color ?? '#2c3e50' }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="topbar_color_picker" class="form-label font-size-12 fw-bold">Topbar</label>
                                                <input type="color" class="form-control form-control-color w-100" id="topbar_color_picker" value="{{ $setting->topbar_custom_color ?? '#ffffff' }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="footer_color_picker" class="form-label font-size-12 fw-bold">Footer</label>
                                                <input type="color" class="form-control form-control-color w-100" id="footer_color_picker" value="{{ $setting->footer_custom_color ?? '#ffffff' }}">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="body_color_picker" class="form-label font-size-12 fw-bold">Background</label>
                                                <input type="color" class="form-control form-control-color w-100" id="body_color_picker" value="{{ $setting->body_custom_color ?? '#f8f8fb' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                        <x-Main::premium.button type="button" variant="secondary" id="prevBtn" style="display:none;" icon="bx-chevron-left">Previous</x-Main::premium.button>
                        <div class="ms-auto d-flex gap-2">
                            <x-Main::premium.button type="button" variant="info" id="nextBtn">Next <i class="bx bx-chevron-right ms-1"></i></x-Main::premium.button>
                            <x-Main::premium.button type="submit" variant="primary">Save Changes <i class="bx bx-save ms-1"></i></x-Main::premium.button>
                        </div>
                    </div>
                </form>
            </div>
        </x-Main::premium.panel>
    </div>
</div>

<!-- Custom Theme Modal -->
<div class="modal fade" id="customThemeModal" tabindex="-1" aria-labelledby="customThemeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title" id="customThemeModalLabel">Create Custom Theme</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label for="modal_topbar_color" class="form-label">Topbar Color</label>
                        <input type="color" class="form-control form-control-color w-100" id="modal_topbar_color" value="{{ $setting->topbar_custom_color ?? '#ffffff' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="modal_sidebar_color" class="form-label">Sidebar Color</label>
                        <input type="color" class="form-control form-control-color w-100" id="modal_sidebar_color" value="{{ $setting->sidebar_custom_color ?? '#2c3e50' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="modal_footer_color" class="form-label">Footer Color</label>
                        <input type="color" class="form-control form-control-color w-100" id="modal_footer_color" value="{{ $setting->footer_custom_color ?? '#ffffff' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="modal_body_color" class="form-label">Page Content Color</label>
                        <input type="color" class="form-control form-control-color w-100" id="modal_body_color" value="{{ $setting->body_custom_color ?? '#f8f8fb' }}">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <x-Main::premium.button type="button" variant="secondary" data-bs-dismiss="modal">Close</x-Main::premium.button>
                <x-Main::premium.button type="button" variant="primary" onclick="applyCustomThemeFromModal()">Apply Theme</x-Main::premium.button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Wizard Logic
        let currentStep = 1;
        const totalSteps = 4;

        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const progressBar = document.querySelector('.progress-bar');
        const stepIndicators = document.querySelectorAll('.step-indicator');

        function updateStep(step) {
            // Hide all steps
            document.querySelectorAll('.wizard-step').forEach(el => el.classList.add('d-none'));
            // Show current step
            const currentStepEl = document.getElementById('step-' + step);
            if (currentStepEl) currentStepEl.classList.remove('d-none');

            // Update buttons
            if (step === 1) {
                prevBtn.style.display = 'none';
            } else {
                prevBtn.style.display = 'inline-block';
            }

            if (step === totalSteps) {
                nextBtn.style.display = 'none';
            } else {
                nextBtn.style.display = 'inline-block';
            }

            // Update Progress Bar
            const progress = (step / totalSteps) * 100;
            progressBar.style.width = progress + '%';
            progressBar.setAttribute('aria-valuenow', progress);

            // Update Indicators
            stepIndicators.forEach(indicator => {
                const indicatorStep = parseInt(indicator.getAttribute('data-step'));
                const icon = indicator.querySelector('.status-icon');
                const text = indicator.querySelector('.status-text');

                // Remove previous state classes
                indicator.classList.remove('active');
                icon.classList.remove('bg-primary', 'bg-success', 'bg-secondary');
                icon.classList.add('bg-secondary'); // default
                text.classList.remove('text-primary');

                if (indicatorStep === step) {
                    indicator.classList.add('active');
                    icon.classList.remove('bg-secondary');
                    icon.classList.add('bg-primary');
                    text.classList.add('text-primary');
                } else if (indicatorStep < step) {
                    icon.classList.remove('bg-secondary');
                    icon.classList.add('bg-success'); // Completed
                    // Optional: Add checkmark icon HTML if desired, for now keeping numbers
                }
            });
        }

        nextBtn.addEventListener('click', function() {
            if (currentStep < totalSteps) {
                currentStep++;
                updateStep(currentStep);
            }
        });

        prevBtn.addEventListener('click', function() {
            if (currentStep > 1) {
                currentStep--;
                updateStep(currentStep);
            }
        });

        stepIndicators.forEach(indicator => {
            indicator.addEventListener('click', function() {
                const step = parseInt(this.getAttribute('data-step'));
                currentStep = step;
                updateStep(currentStep);
            });
        });

        // Initialize Wizard
        updateStep(currentStep);


        // Auto-select Custom Radio Logic and Sync Hidden Inputs
        const sections = ['topbar', 'sidebar', 'footer', 'body'];
        sections.forEach(section => {
            const colorPicker = document.getElementById(section + '_color_picker');
            const hiddenInput = document.getElementById(section + '_gradient_val');
            const customRadio = document.getElementById(section + '_custom');

            if (colorPicker && hiddenInput) {
                colorPicker.addEventListener('input', function() {
                    if (customRadio) customRadio.checked = true;
                    hiddenInput.value = this.value; // Sync hex to hidden input
                });
                colorPicker.addEventListener('click', function() {
                    if (customRadio) customRadio.checked = true;
                });
            }
        });

        // Footer toggle functionality
        const footerToggle = document.getElementById('footer_enabled');
        const footerColorSection = document.getElementById('footer_color_section');

        function toggleFooterOptions() {
            if (footerToggle && footerColorSection) {
                if (footerToggle.checked) {
                    footerColorSection.style.opacity = '1';
                    footerColorSection.style.pointerEvents = 'auto';
                } else {
                    footerColorSection.style.opacity = '0.5';
                    footerColorSection.style.pointerEvents = 'none';
                }
            }
        }

        if (footerToggle) {
            footerToggle.addEventListener('change', toggleFooterOptions);
            toggleFooterOptions(); // Initialize on load
        }

        // Highlight Active Preset on Load
        const currentSidebarColor = '{{ $setting->sidebar_custom_color ?? "" }}';
        const currentTopbarColor = '{{ $setting->topbar_custom_color ?? "" }}';
        const currentLayoutMode = '{{ $setting->layout_mode ?? "light" }}';
        const sidebarColorType = '{{ $setting->sidebar_color ?? "light" }}';
        const topbarColorType = '{{ $setting->topbar_color ?? "light" }}';
        const footerColorType = '{{ $setting->footer_color ?? "light" }}';

        // Match current settings to a preset
        let matchedPreset = null;

        if (sidebarColorType === 'light' && topbarColorType === 'light' && footerColorType === 'light' && currentLayoutMode === 'light') {
            matchedPreset = 'light';
        } else if (sidebarColorType === 'dark' && topbarColorType === 'dark' && footerColorType === 'dark' && currentLayoutMode === 'dark') {
            matchedPreset = 'dark';
        } else if (currentSidebarColor === '#2c3e50' && currentTopbarColor === '#2c3e50') {
            matchedPreset = 'blue';
        } else if (currentSidebarColor === '#6f42c1') {
            matchedPreset = 'purple';
        } else if (currentSidebarColor && currentSidebarColor.includes('linear-gradient') && currentSidebarColor.includes('2c3e50')) {
            matchedPreset = 'midnight';
        } else if (currentSidebarColor && currentSidebarColor.includes('linear-gradient') && currentSidebarColor.includes('ff512f')) {
            matchedPreset = 'sunset';
        } else if (currentSidebarColor && currentSidebarColor.includes('linear-gradient') && currentSidebarColor.includes('1cb5e0')) {
            matchedPreset = 'ocean';
        }

        // Highlight the matched preset
        if (matchedPreset) {
            const selectedPreset = document.querySelector(`.theme-preset[data-preset="${matchedPreset}"]`);
            if (selectedPreset) {
                selectedPreset.classList.add('border-primary'); // Using Bootstrap class for simplicity
                selectedPreset.style.borderWidth = "2px";
            }
        }
    });

    // Make accessible globally
    window.applyPreset = function(preset) {
        // Highlight Selected Preset
        document.querySelectorAll('.theme-preset').forEach(el => {
            el.classList.remove('border-primary', 'ring-primary');
            el.style.borderWidth = "";
            el.classList.add('border');
        });

        const selectedPreset = document.querySelector(`.theme-preset[data-preset="${preset}"]`);
        if (selectedPreset) {
            selectedPreset.classList.remove('border');
            selectedPreset.classList.add('border-primary');
            selectedPreset.style.borderWidth = "2px";
        }

        const presets = {
            'light': {
                'layout_mode': 'light',
                'topbar_color': 'light',
                'sidebar_color': 'light',
                'footer_color': 'light'
            },
            'dark': {
                'layout_mode': 'dark',
                'topbar_color': 'dark',
                'sidebar_color': 'dark',
                'footer_color': 'dark'
            },
            'blue': {
                'layout_mode': 'light',
                'topbar_color': 'custom',
                'topbar_custom_color': '#2c3e50',
                'sidebar_color': 'custom',
                'sidebar_custom_color': '#2c3e50',
                'footer_color': 'custom',
                'footer_custom_color': '#2c3e50'
            },
            'purple': {
                'layout_mode': 'light',
                'topbar_color': 'custom',
                'topbar_custom_color': '#6f42c1',
                'sidebar_color': 'custom',
                'sidebar_custom_color': '#6f42c1',
                'footer_color': 'custom',
                'footer_custom_color': '#6f42c1'
            },
            'midnight': {
                'layout_mode': 'light',
                'topbar_color': 'custom',
                'topbar_custom_color': 'linear-gradient(to right, #2c3e50, #4ca1af)',
                'sidebar_color': 'custom',
                'sidebar_custom_color': 'linear-gradient(to right, #2c3e50, #4ca1af)',
                'footer_color': 'custom',
                'footer_custom_color': 'linear-gradient(to right, #2c3e50, #4ca1af)'
            },
            'sunset': {
                'layout_mode': 'light',
                'topbar_color': 'custom',
                'topbar_custom_color': 'linear-gradient(to right, #ff512f, #dd2476)',
                'sidebar_color': 'custom',
                'sidebar_custom_color': 'linear-gradient(to right, #ff512f, #dd2476)',
                'footer_color': 'custom',
                'footer_custom_color': 'linear-gradient(to right, #ff512f, #dd2476)'
            },
            'ocean': {
                'layout_mode': 'light',
                'topbar_color': 'custom',
                'topbar_custom_color': 'linear-gradient(to right, #1cb5e0, #000046)',
                'sidebar_color': 'custom',
                'sidebar_custom_color': 'linear-gradient(to right, #1cb5e0, #000046)',
                'footer_color': 'custom',
                'footer_custom_color': 'linear-gradient(to right, #1cb5e0, #000046)'
            }
        };

        const config = presets[preset];
        if (!config) return;

        // Apply Layout Mode
        if (config.layout_mode) {
            const modeEl = document.getElementById('layout_mode_' + config.layout_mode);
            if (modeEl) modeEl.checked = true;
        }

        // Reset Body Color to Default for presets
        const bodyDefault = document.getElementById('body_default');
        if (bodyDefault) bodyDefault.checked = true;

        // Helper to set color and hidden input
        const setColor = (section, type, value) => {
            const radio = document.getElementById(section + '_' + type);
            if (radio) radio.checked = true;

            if (type === 'custom' && value) {
                const hiddenInput = document.getElementById(section + '_gradient_val');
                if (hiddenInput) hiddenInput.value = value;

                // If it's a hex, update picker, otherwise ignore (picker doesn't support gradients)
                if (value.startsWith('#')) {
                    const picker = document.getElementById(section + '_color_picker');
                    if (picker) picker.value = value;
                }
            }
        };

        // Apply Colors
        if (config.topbar_color) setColor('topbar', config.topbar_color, config.topbar_custom_color);
        if (config.sidebar_color) setColor('sidebar', config.sidebar_color, config.sidebar_custom_color);
        if (config.footer_color) setColor('footer', config.footer_color, config.footer_custom_color);
    }

    window.applyCustomThemeFromModal = function() {
        // Get values from modal
        const topbarColor = document.getElementById('modal_topbar_color').value;
        const sidebarColor = document.getElementById('modal_sidebar_color').value;
        const footerColor = document.getElementById('modal_footer_color').value;
        const bodyColor = document.getElementById('modal_body_color').value;

        // Apply to main form hidden inputs and radios
        // Topbar
        document.getElementById('topbar_custom').checked = true;
        document.getElementById('topbar_gradient_val').value = topbarColor;
        document.getElementById('topbar_color_picker').value = topbarColor;

        // Sidebar
        document.getElementById('sidebar_custom').checked = true;
        document.getElementById('sidebar_gradient_val').value = sidebarColor;
        document.getElementById('sidebar_color_picker').value = sidebarColor;

        // Footer
        document.getElementById('footer_custom').checked = true;
        document.getElementById('footer_gradient_val').value = footerColor;
        document.getElementById('footer_color_picker').value = footerColor;

        // Body
        document.getElementById('body_custom').checked = true;
        document.getElementById('body_gradient_val').value = bodyColor;
        document.getElementById('body_color_picker').value = bodyColor;

        // Close Modal
        const modalEl = document.getElementById('customThemeModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();

        // Submit form automatically to apply changes immediately
        document.getElementById('themeSettingsForm').submit();
    }
</script>
@endpush
@endsection