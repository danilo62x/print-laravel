<?php

namespace App\Support;

/**
 * Mock authentication (mirrors print/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (grafica@print.com / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'grafica@print.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,company:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Usuário';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Usuário';
        $name = $isDemo ? 'Camila Prado' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Gerente de Produção',
            'company' => 'Gráfica Express',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Gerente de Produção',
            'company' => '',
        ];
    }
}
