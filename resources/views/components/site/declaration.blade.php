@props(['document'])
<x-form.checkbox name="declaration" required class="md:col-span-2"
    label="I hereby declare that the information provided is true and correct to the best of my knowledge and belief."
    :hint="'I understand that any false information may lead to the denial or revocation of my '.$document.'.'" />
