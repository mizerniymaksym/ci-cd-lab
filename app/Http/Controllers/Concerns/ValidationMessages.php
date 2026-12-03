<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

trait ValidationMessages
{
    protected function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» є обовʼязковим.',
            'min' => 'Поле «:attribute» має містити щонайменше :min символи.',
            'max' => 'Поле «:attribute» не може бути довшим за :max символів.',
            'numeric' => 'Поле «:attribute» має бути числом.',
            'between' => 'Поле «:attribute» має бути в межах від :min до :max.',
            'exists' => 'Обране значення поля «:attribute» не існує.',
            'unique' => 'Таке значення поля «:attribute» вже використовується.',
            'alpha_dash' => 'Поле «:attribute» може містити лише латинські літери, цифри, дефіс і підкреслення.',
            'regex' => 'Поле «:attribute» має неправильний формат.',
            'email' => 'Поле «:attribute» має містити коректну адресу електронної пошти.',
            'confirmed' => 'Підтвердження поля «:attribute» не збігається.',
        ];
    }
}
