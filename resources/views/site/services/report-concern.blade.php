<x-site.service-form :$type intro="Please use this form to report any concerns. Provide as much detail as possible." button="Submit Concern Report" tone="danger">
    <x-site.form-section title="1. Your Information (Who)">
        <x-form.input name="reporter_name" label="Your Full Name" required autocomplete="name" />
        <x-form.input name="reporter_email" type="email" label="Email Address" required autocomplete="email" />
        <x-form.input name="reporter_phone" type="tel" label="Phone Number" maxlength="20" autocomplete="tel" />
        <x-form.input name="reporter_address" label="Your Residential Address" autocomplete="street-address" />
    </x-site.form-section>
    <x-site.form-section title="2. Concern Details (Where & When)">
        <x-form.input name="concern_date" type="date" label="Date of Concern" required min="1900-01-02" max="{{ today()->toDateString() }}" />
        <x-form.input name="concern_time" type="time" label="Time of Concern" />
        <x-form.select name="concern_barangay" label="Location of Concern" :options="config('site.barangays')" placeholder="Select Barangay" required />
        <x-form.input name="concern_place" label="Exact Place" placeholder="Street, landmark, details" />
        <x-form.textarea name="concern_description" label="Description of Concern" required wrapper="md:col-span-2" rows="5" />
    </x-site.form-section>
</x-site.service-form>
