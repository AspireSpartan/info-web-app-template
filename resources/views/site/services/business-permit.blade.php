<x-site.service-form :$type intro="Please fill out the form below accurately to apply for your business permit.">
    <x-site.form-section title="1. Business Information">
        <x-form.input name="business_name" label="Business Name" required autocomplete="organization" />
        <x-form.select name="business_type" label="Type of Business" :options="config('site.business_types')" placeholder="Select Type" required />
        <x-form.select name="business_barangay" label="Business Barangay" :options="config('site.barangays')" placeholder="Select Barangay" required />
        <x-form.input name="business_address" label="Full Business Address" required placeholder="Street, Building, Zone, etc." />
        <x-form.input name="business_phone" type="tel" label="Business Phone" maxlength="20" />
        <x-form.input name="business_email" type="email" label="Business Email" required />
    </x-site.form-section>
    <x-site.form-section title="2. Owner/Applicant Information">
        <x-form.input name="owner_first_name" label="First Name" required autocomplete="given-name" />
        <x-form.input name="owner_last_name" label="Last Name" required autocomplete="family-name" />
        <x-form.input name="owner_address" label="Residential Address" required wrapper="md:col-span-2" autocomplete="street-address" />
        <x-form.input name="owner_phone" type="tel" label="Phone Number" required maxlength="20" autocomplete="tel" />
        <x-form.input name="owner_email" type="email" label="Email Address" required autocomplete="email" />
    </x-site.form-section>
    <x-site.form-section title="3. Business Activity / Nature">
        <x-form.textarea name="business_activity" label="Describe your business activity in detail" required wrapper="md:col-span-2" />
        <x-form.input name="capitalization" type="number" label="Total Capitalization (PHP)" required min="0" max="9999999999.99" step="0.01" inputmode="decimal" />
    </x-site.form-section>
    <x-site.form-section title="4. Declaration and Consent">
        <x-site.declaration document="business permit" />
    </x-site.form-section>
</x-site.service-form>
