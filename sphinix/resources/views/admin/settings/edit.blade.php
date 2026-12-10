<x-admin.layouts.app title="Agency Settings — Sphinix CMS" heading="Agency Stats, Contact Details & Media">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6 max-w-5xl">
        @csrf
        @method('PUT')

        <!-- 1. Agency Metrics -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">1. Agency Proof Stats</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Shown across the Homepage hero, About Us page, and service footers.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="flex flex-col gap-1.5">
                    <label for="years_label" class="font-semibold text-[13px] text-[#171717]">Years in Business *</label>
                    <input id="years_label" name="years_label" type="text" value="{{ old('years_label', $settings['years_label']) }}" required class="admin-input tabular-nums">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="clients_count_label" class="font-semibold text-[13px] text-[#171717]">Clients Served *</label>
                    <input id="clients_count_label" name="clients_count_label" type="text" value="{{ old('clients_count_label', $settings['clients_count_label']) }}" required class="admin-input tabular-nums">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="projects_count_label" class="font-semibold text-[13px] text-[#171717]">Projects Delivered *</label>
                    <input id="projects_count_label" name="projects_count_label" type="text" value="{{ old('projects_count_label', $settings['projects_count_label']) }}" required class="admin-input tabular-nums">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="industries_count_label" class="font-semibold text-[13px] text-[#171717]">Industries Covered *</label>
                    <input id="industries_count_label" name="industries_count_label" type="text" value="{{ old('industries_count_label', $settings['industries_count_label']) }}" required class="admin-input tabular-nums">
                </div>
            </div>
        </section>

        <!-- 2. Contact & Office Locations -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">2. Contact Details &amp; Office Locations</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Synced across the Side Menu drawer, Contact page, About page, and Site Footer.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="primary_email" class="font-semibold text-[13px] text-[#171717]">Primary Email *</label>
                    <input id="primary_email" name="primary_email" type="email" value="{{ old('primary_email', $settings['primary_email']) }}" required class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="whatsapp_number" class="font-semibold text-[13px] text-[#171717]">WhatsApp Number (Digits with Country Code) *</label>
                    <input id="whatsapp_number" name="whatsapp_number" type="text" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" required placeholder="e.g. 917048239155" class="admin-input tabular-nums">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="primary_phone" class="font-semibold text-[13px] text-[#171717]">Head Office Phone *</label>
                    <input id="primary_phone" name="primary_phone" type="text" value="{{ old('primary_phone', $settings['primary_phone']) }}" required class="admin-input tabular-nums">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="studio_phone" class="font-semibold text-[13px] text-[#171717]">Creative Studio Phone *</label>
                    <input id="studio_phone" name="studio_phone" type="text" value="{{ old('studio_phone', $settings['studio_phone']) }}" required class="admin-input tabular-nums">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="head_office_address" class="font-semibold text-[13px] text-[#171717]">Head Office Address *</label>
                    <textarea id="head_office_address" name="head_office_address" rows="2" required class="admin-textarea">{{ old('head_office_address', $settings['head_office_address']) }}</textarea>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="studio_address" class="font-semibold text-[13px] text-[#171717]">Creative Studio Address *</label>
                    <textarea id="studio_address" name="studio_address" rows="2" required class="admin-textarea">{{ old('studio_address', $settings['studio_address']) }}</textarea>
                </div>
            </div>

            <div class="flex flex-col gap-1.5 sm:max-w-md">
                <label for="studio_hours" class="font-semibold text-[13px] text-[#171717]">Working Hours *</label>
                <input id="studio_hours" name="studio_hours" type="text" value="{{ old('studio_hours', $settings['studio_hours']) }}" required class="admin-input">
            </div>
        </section>

        <!-- 3. Media & Company Profile Brochure -->
        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">3. Showreel &amp; Company Profile Brochure (PDF)</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Manage the Homepage showreel video and downloadable PDF brochure.</p>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="agency_reel_url" class="font-semibold text-[13px] text-[#171717]">Home Agency Showreel Video URL (Optional)</label>
                <input id="agency_reel_url" name="agency_reel_url" type="text" value="{{ old('agency_reel_url', $settings['agency_reel_url']) }}" placeholder="YouTube / Vimeo / MP4 URL" class="admin-input">
            </div>

            <div class="p-4 rounded-[10px] bg-[#FAF9F7] border border-black/[0.08] flex flex-col gap-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-col gap-0.5">
                        <label for="company_profile_pdf" class="font-semibold text-[13.5px] text-[#171717]">Company Profile Brochure (PDF)</label>
                        <p class="text-[12.5px] text-[#525252]">When uploaded, the “Download Company Profile” button automatically appears on the Homepage and About page.</p>
                    </div>
                    @if (! empty($settings['company_profile_pdf']))
                        <a href="{{ route('company-profile.download') }}"
                           class="admin-btn-secondary h-8 px-3 text-[12.5px]">
                            <span>Download Current PDF</span>
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">download</span>
                        </a>
                    @endif
                </div>

                <x-admin.file-input name="company_profile_pdf" id="company_profile_pdf" accept=".pdf,application/pdf" hint="Click “Choose file” to upload your Company Profile brochure PDF (max 10 MB)." />

                @if (! empty($settings['company_profile_pdf']))
                    <label class="inline-flex items-center gap-2 text-[13px] text-[#dc2626] cursor-pointer w-fit">
                        <input type="checkbox" name="remove_company_profile" value="1" class="rounded border-black/20 text-[#A83300] focus:ring-[#A83300]">
                        <span>Remove current brochure PDF</span>
                    </label>
                @endif
            </div>
        </section>

        <div>
            <button type="submit" class="admin-btn-primary h-10 px-6 text-[14px]">
                Save Agency Settings
            </button>
        </div>
    </form>

    <!-- 4. Admin Account Password & Security -->
    <form action="{{ route('admin.settings.password') }}" method="POST" class="flex flex-col gap-5 max-w-5xl mt-6">
        @csrf
        @method('PUT')

        <section class="admin-card p-6 md:p-7 flex flex-col gap-5">
            <div class="border-b border-black/[0.08] pb-3">
                <h2 class="font-display font-semibold text-[17px] text-[#171717]">4. Admin Password &amp; Security</h2>
                <p class="text-[13px] text-[#525252] mt-0.5">Update your administrator password. Passwords are stored using strong adaptive hashing (bcrypt) and require at least 10 characters with uppercase, lowercase, numbers, and symbols.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="current_password" class="font-semibold text-[13px] text-[#171717]">Current Password *</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="new_password" class="font-semibold text-[13px] text-[#171717]">New Strong Password *</label>
                    <input id="new_password" name="password" type="password" required minlength="10" autocomplete="new-password" class="admin-input">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="font-semibold text-[13px] text-[#171717]">Confirm New Password *</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required minlength="10" autocomplete="new-password" class="admin-input">
                </div>
            </div>

            <div>
                <button type="submit" class="admin-btn-secondary h-10 px-5 text-[13.5px]">
                    Update Admin Password
                </button>
            </div>
        </section>
    </form>
</x-admin.layouts.app>
