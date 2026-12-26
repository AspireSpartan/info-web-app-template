<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

/** Rules that every public form shares. */
abstract class SiteFormRequest extends FormRequest
{
    /** An invisible field. People leave it empty, simple spam bots fill it in. */
    public const TRAP = 'website';

    protected const PHONE = ['string', 'max:20', 'regex:/^[0-9+()\-\s]{7,20}$/'];

    protected const MONEY = ['numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'];

    /** @return array<string, mixed> */
    abstract protected function fields(): array;

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [...$this->fields(), self::TRAP => ['prohibited']];
    }

    /** The checked answers to store, without the trap and the tick box. @return array<string, mixed> */
    public function answers(): array
    {
        return Arr::except($this->validated(), [self::TRAP, 'declaration']);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            '*.regex' => 'Please enter a valid phone number.',
            'declaration.accepted' => 'Please tick the box to confirm that your information is correct.',
        ];
    }
}
