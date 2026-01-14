@extends('Main::layouts.app')

@section('title', 'Company Settings')

@section('content')
<div class="row clearfix">
    <div class="col-lg-12">
        <x-Main::premium.header
            title="Company Settings"
            subtitle="Manage your organization's profile, branding, and configuration">
        </x-Main::premium.header>

        <form action="{{ route('dashboard.settings.company.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-4 mb-4">
                <!-- General Information -->
                <div class="col-lg-8">
                    <x-Main::premium.panel>
                        <div class="p-3 border-bottom bg-light bg-opacity-50">
                            <h5 class="card-title mb-0 d-flex align-items-center">
                                <i class="bx bx-building-house me-2 text-primary"></i> General Information
                            </h5>
                        </div>
                        <div class="p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <x-Main::premium.form.input name="company_name" label="Company Name" value="{{ old('company_name', $setting->company_name) }}" icon="bx bx-buildings" required="true" />
                                </div>
                                <div class="col-md-6">
                                    <x-Main::premium.form.input name="short_name" label="Short Name (Abbreviation)" value="{{ old('short_name', $setting->short_name) }}" icon="bx bx-id-card" />
                                </div>
                                <div class="col-md-6">
                                    <x-Main::premium.form.input name="contact_person" label="Contact Person" value="{{ old('contact_person', $setting->contact_person) }}" icon="bx bx-user" />
                                </div>
                                <div class="col-md-6">
                                    <x-Main::premium.form.input name="website_url" label="Website URL" value="{{ old('website_url', $setting->website_url) }}" icon="bx bx-globe" type="url" />
                                </div>
                            </div>
                        </div>
                    </x-Main::premium.panel>

                    <div class="mt-4">
                        <x-Main::premium.panel>
                            <div class="p-3 border-bottom bg-light bg-opacity-50">
                                <h5 class="card-title mb-0 d-flex align-items-center">
                                    <i class="bx bx-map-pin me-2 text-danger"></i> Contact & Location
                                </h5>
                            </div>
                            <div class="p-4">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label for="address" class="form-label fw-semibold">Address</label>
                                        <textarea class="form-control" id="address" name="address" rows="2">{{ old('address', $setting->address) }}</textarea>
                                    </div>
                                    <div class="col-md-4">
                                        <x-Main::premium.form.input name="city" label="City" value="{{ old('city', $setting->city) }}" />
                                    </div>
                                    <div class="col-md-4">
                                        <x-Main::premium.form.input name="state" label="State/Province" value="{{ old('state', $setting->state) }}" />
                                    </div>
                                    <div class="col-md-4">
                                        <x-Main::premium.form.input name="zip_code" label="Zip/Postal Code" value="{{ old('zip_code', $setting->zip_code) }}" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="country" label="Country" value="{{ old('country', $setting->country) }}" icon="bx bx-flag" />
                                    </div>
                                    <div class="col-md-6">
                                        <!-- Spacer or another field -->
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="email" label="Contact Email" value="{{ old('email', $setting->email) }}" icon="bx bx-envelope" type="email" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="phone" label="Phone Number" value="{{ old('phone', $setting->phone) }}" icon="bx bx-phone" />
                                    </div>
                                </div>
                            </div>
                        </x-Main::premium.panel>
                    </div>

                    <div class="mt-4">
                        <x-Main::premium.panel>
                            <div class="p-3 border-bottom bg-light bg-opacity-50">
                                <h5 class="card-title mb-0 d-flex align-items-center">
                                    <i class="bx bx-cog me-2 text-secondary"></i> Regional & Formatting
                                </h5>
                            </div>
                            <div class="p-4">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Date Format</label>
                                        <select class="form-select" name="date_format">
                                            <option value="Y-m-d" {{ old('date_format', $setting->date_format) == 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD</option>
                                            <option value="d/m/Y" {{ old('date_format', $setting->date_format) == 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY</option>
                                            <option value="m/d/Y" {{ old('date_format', $setting->date_format) == 'm/d/Y' ? 'selected' : '' }}>MM/DD/YYYY</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Time Format</label>
                                        <select class="form-select" name="time_format">
                                            <option value="H:i:s" {{ old('time_format', $setting->time_format) == 'H:i:s' ? 'selected' : '' }}>24 Hour (HH:mm:ss)</option>
                                            <option value="h:i A" {{ old('time_format', $setting->time_format) == 'h:i A' ? 'selected' : '' }}>12 Hour (hh:mm AM/PM)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <x-Main::premium.form.input name="timezone" label="Timezone" value="{{ old('timezone', $setting->timezone ?? 'UTC') }}" icon="bx bx-time" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="currency_symbol" label="Currency Symbol" value="{{ old('currency_symbol', $setting->currency_symbol) }}" icon="bx bx-dollar" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="currency_code" label="Currency Code" value="{{ old('currency_code', $setting->currency_code) }}" icon="bx bx-money" />
                                    </div>
                                </div>
                            </div>
                        </x-Main::premium.panel>
                    </div>

                    <div class="mt-4">
                        <x-Main::premium.panel>
                            <div class="p-3 border-bottom bg-light bg-opacity-50">
                                <h5 class="card-title mb-0 d-flex align-items-center">
                                    <i class="bx bx-share-alt me-2 text-info"></i> Social Media Presence
                                </h5>
                            </div>
                            <div class="p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="social_facebook" label="Facebook URL" value="{{ old('social_facebook', $setting->social_facebook) }}" icon="bx bxl-facebook" type="url" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="social_twitter" label="Twitter/X URL" value="{{ old('social_twitter', $setting->social_twitter) }}" icon="bx bxl-twitter" type="url" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="social_linkedin" label="LinkedIn URL" value="{{ old('social_linkedin', $setting->social_linkedin) }}" icon="bx bxl-linkedin" type="url" />
                                    </div>
                                    <div class="col-md-6">
                                        <x-Main::premium.form.input name="social_instagram" label="Instagram URL" value="{{ old('social_instagram', $setting->social_instagram) }}" icon="bx bxl-instagram" type="url" />
                                    </div>
                                    <div class="col-md-12">
                                        <x-Main::premium.form.input name="social_youtube" label="YouTube URL" value="{{ old('social_youtube', $setting->social_youtube) }}" icon="bx bxl-youtube" type="url" />
                                    </div>
                                </div>
                            </div>
                        </x-Main::premium.panel>
                    </div>
                </div>

                <!-- Sidebar (Branding, SEO, Features) -->
                <div class="col-lg-4">
                    <x-Main::premium.panel>
                        <div class="p-3 border-bottom bg-light bg-opacity-50">
                            <h5 class="card-title mb-0 d-flex align-items-center">
                                <i class="bx bx-image me-2 text-warning"></i> Brand Assets
                            </h5>
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Favicon</label>
                                <input type="file" class="form-control mb-2" id="favicon" name="favicon">
                                @if($setting->favicon)
                                <div class="p-2 border rounded bg-light text-center">
                                    <img src="{{ asset($setting->favicon) }}" alt="Favicon" class="img-fluid" style="max-height: 32px;">
                                </div>
                                @endif
                            </div>
                            <hr class="text-muted opacity-50">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Logo (Light Mode)</label>
                                <input type="file" class="form-control mb-2" id="logo_dark" name="logo_dark">
                                <small class="text-muted d-block mb-2">Used on light backgrounds</small>
                                @if($setting->logo_dark)
                                <div class="p-2 border rounded bg-white text-center">
                                    <img src="{{ asset($setting->logo_dark) }}" alt="Logo Dark" class="img-fluid" style="max-height: 40px;">
                                </div>
                                @endif
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Logo (Dark Mode)</label>
                                <input type="file" class="form-control mb-2" id="logo_white" name="logo_white">
                                <small class="text-muted d-block mb-2">Used on dark backgrounds</small>
                                @if($setting->logo_white)
                                <div class="p-2 border rounded bg-dark text-center">
                                    <img src="{{ asset($setting->logo_white) }}" alt="Logo White" class="img-fluid" style="max-height: 40px;">
                                </div>
                                @endif
                            </div>
                        </div>
                    </x-Main::premium.panel>

                    <div class="mt-4">
                        <x-Main::premium.panel>
                            <div class="p-3 border-bottom bg-light bg-opacity-50">
                                <h5 class="card-title mb-0 d-flex align-items-center">
                                    <i class="bx bx-search-alt me-2 text-success"></i> SEO Configuration
                                </h5>
                            </div>
                            <div class="p-4">
                                <div class="mb-3">
                                    <x-Main::premium.form.input name="meta_title" label="Meta Title" value="{{ old('meta_title', $setting->meta_title) }}" />
                                </div>
                                <div class="mb-3">
                                    <label for="meta_desc" class="form-label fw-semibold">Meta Description</label>
                                    <textarea class="form-control" id="meta_desc" name="meta_desc" rows="3">{{ old('meta_desc', $setting->meta_desc) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <x-Main::premium.form.input name="meta_tags" label="Keywords (Comma separated)" value="{{ old('meta_tags', $setting->meta_tags) }}" />
                                </div>
                            </div>
                        </x-Main::premium.panel>
                    </div>

                    <div class="mt-4">
                        <x-Main::premium.panel>
                            <div class="p-3 border-bottom bg-light bg-opacity-50">
                                <h5 class="card-title mb-0 d-flex align-items-center">
                                    <i class="bx bx-toggle-right me-2 text-primary"></i> System Features
                                </h5>
                            </div>
                            <div class="p-4">
                                <div class="form-check form-switch form-switch-lg mb-3 d-flex justify-content-between align-items-center ps-0">
                                    <label class="form-check-label ms-0" for="registration_active">User Registration</label>
                                    <input class="form-check-input ms-3 mt-0" type="checkbox" id="registration_active" name="registration_active" {{ old('registration_active', $setting->registration_active ?? true) ? 'checked' : '' }}>
                                </div>
                                <div class="form-check form-switch form-switch-lg mb-3 d-flex justify-content-between align-items-center ps-0">
                                    <label class="form-check-label ms-0" for="password_reset_active">Password Reset</label>
                                    <input class="form-check-input ms-3 mt-0" type="checkbox" id="password_reset_active" name="password_reset_active" {{ old('password_reset_active', $setting->password_reset_active ?? true) ? 'checked' : '' }}>
                                </div>
                            </div>
                        </x-Main::premium.panel>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mb-5">
                <x-Main::premium.button type="submit" variant="primary" icon="save">
                    Save Changes
                </x-Main::premium.button>
            </div>
        </form>
    </div>
</div>
@endsection