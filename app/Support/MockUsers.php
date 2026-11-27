<?php

namespace App\Support;

/**
 * Mock authentication (mirrors stores/auth.ts).
 *
 * The storefront accepts ANY non-empty email/password — there is a suggested
 * demo account (admin@loja.com / demo123) shown on the login screen, but login
 * never fails for non-empty credentials.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'admin@loja.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * Returns a session-user array for any non-empty credentials.
     *
     * @return array{id:int,name:string,email:string,addresses:array}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $handle = explode('@', $email)[0] ?? 'cliente';
        $name = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Cliente';
        $name = ucfirst($name);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'addresses' => [$this->defaultAddress()],
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'addresses' => [],
        ];
    }

    /** @return array<string,mixed> */
    public function defaultAddress(): array
    {
        return [
            'id' => 1,
            'label' => 'Casa',
            'recipient' => 'Cliente Demo',
            'street' => 'Av. das Flores',
            'number' => '1000',
            'complement' => 'Apto 42',
            'district' => 'Centro',
            'city' => 'São Paulo',
            'state' => 'SP',
            'zip' => '01000-000',
            'isDefault' => true,
        ];
    }
}
