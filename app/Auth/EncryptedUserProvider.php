<?php

namespace App\Auth;

use App\Support\Pii;
use Illuminate\Auth\EloquentUserProvider;

/** Finds accounts by the keyed email index, because the stored address is encrypted. */
class EncryptedUserProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials)
    {
        if (array_key_exists('email', $credentials)) {
            $index = is_string($credentials['email']) ? Pii::email($credentials['email']) : null;
            unset($credentials['email']);
            if ($index === null) {
                return null;
            }
            $credentials['email_index'] = $index;
        }

        return parent::retrieveByCredentials($credentials);
    }
}
