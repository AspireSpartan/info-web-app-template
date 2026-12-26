@php($barangays = config('site.barangays'))
<x-site.service-form :$type intro="Please fill out the form below accurately to apply for your Community Tax Certificate.">
    <x-site.form-section title="1. Personal Information">
        <x-form.input name="last_name" label="Last Name" required autocomplete="family-name" />
        <x-form.input name="first_name" label="First Name" required autocomplete="given-name" />
        <x-form.input name="middle_name" label="Middle Name" />
        <x-form.input name="suffix" label="Suffix (e.g., Jr., Sr.)" maxlength="20" />
        <x-form.select name="barangay" label="Barangay" :options="$barangays" placeholder="Select Barangay" required />
        <x-form.input name="residential_address" label="Residential Address (Street, House No., etc.)" required autocomplete="street-address" />
        <x-form.input name="date_of_birth" type="date" label="Date of Birth" required min="1900-01-02" max="{{ today()->subDay()->toDateString() }}" />
        <x-form.input name="place_of_birth" label="Place of Birth" required />
        <x-form.input name="citizenship" label="Citizenship" value="Filipino" required />
        <x-form.select name="civil_status" label="Civil Status" :options="config('site.civil_statuses')" placeholder="Select Status" required />
        <x-form.input name="profession" label="Profession / Occupation / Business" required wrapper="md:col-span-2" />
    </x-site.form-section>
    <div x-data="communityTax({{ Js::from(config('site.community_tax')) }}, {{ Js::from(old('gross_annual_income', '')) }})">
        <x-site.form-section title="2. Income and Tax Details">
            <x-form.input name="gross_annual_income" type="number" label="Gross Annual Income (PHP)" required x-model="income" min="0" max="9999999999.99" step="0.01" inputmode="decimal" />
            <div>
                <p class="mb-1 text-sm font-medium text-gray-700">Community Tax Due</p>
                <p class="rounded-md bg-gray-100 px-3 py-2 font-semibold" aria-live="polite">PHP <span x-text="tax">{{ number_format(config('site.community_tax.basic'), 2) }}</span></p>
                <p class="mt-1 text-xs text-gray-600">PHP {{ config('site.community_tax.basic') }} plus PHP {{ config('site.community_tax.rate') }} for every PHP {{ number_format(config('site.community_tax.per')) }} of income, worked out for you.</p>
            </div>
        </x-site.form-section>
    </div>
    <x-site.form-section title="3. Declaration and Consent">
        <x-site.declaration document="Community Tax Certificate" />
    </x-site.form-section>
</x-site.service-form>
