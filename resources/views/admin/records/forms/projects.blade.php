<x-form.input name="title" label="Title" :value="$record->title" required />
<x-form.input name="site" label="Site" :value="$record->site" required />
<x-form.textarea name="scope" label="Scope" :value="$record->scope" required />
<x-form.textarea name="outcome" label="Outcome" :value="$record->outcome" required />
<x-form.input name="url" type="url" label="Web address for more details" :value="$record->url" maxlength="2048" placeholder="https://" />
<x-form.image name="image" label="Picture" :value="$record->image" />
