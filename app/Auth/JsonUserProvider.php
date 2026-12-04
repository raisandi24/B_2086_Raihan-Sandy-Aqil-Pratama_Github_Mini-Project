<?php

namespace App\Auth;

use App\Models\User;
use App\Services\JsonDataStore;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Hash;

class JsonUserProvider implements UserProvider
{
    public function __construct(private JsonDataStore $store) {}

    private function makeUser(?array $row): ?User
    {
        if (! $row) return null;
        $user = new User();
        $user->setRawAttributes($row, true);
        return $user;
    }

    public function retrieveById($identifier): ?Authenticatable { return $this->makeUser($this->store->findUserById($identifier)); }
    public function retrieveByToken($identifier, #[\SensitiveParameter] $token): ?Authenticatable
    {
        $row = $this->store->findUserById($identifier);
        return $row && !empty($row['remember_token']) && hash_equals($row['remember_token'], $token) ? $this->makeUser($row) : null;
    }
    public function updateRememberToken(Authenticatable $user, #[\SensitiveParameter] $token): void
    {
        // Fitur remember-me tidak digunakan pada penyimpanan JSON ini.
    }
    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials): ?Authenticatable
    {
        if (empty($credentials['email'])) return null;
        return $this->makeUser($this->store->findUserByEmail($credentials['email']));
    }
    public function validateCredentials(Authenticatable $user, #[\SensitiveParameter] array $credentials): bool
    {
        return isset($credentials['password']) && Hash::check($credentials['password'], $user->getAuthPassword());
    }
    public function rehashPasswordIfRequired(Authenticatable $user, #[\SensitiveParameter] array $credentials, bool $force = false): void
    {
        // Kata sandi demo dikelola melalui file users.json.
    }
}
