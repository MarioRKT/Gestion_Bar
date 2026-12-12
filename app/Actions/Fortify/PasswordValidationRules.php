<?php

namespace App\Actions\Fortify;

use Illuminate\Validation\Rules\Password;

trait PasswordValidationRules
{
    /**
     * Règles de validation communes à tous les mots de passe.
     *
     * @return array<int, \Illuminate\Contracts\Validation\Rule|array<mixed>|string>
     */
    protected function passwordRules(): array
    {
        // 8 caractères minimum, champ "password_confirmation" obligatoire
        return ['required', 'string', Password::min(8), 'confirmed'];
    }
}
