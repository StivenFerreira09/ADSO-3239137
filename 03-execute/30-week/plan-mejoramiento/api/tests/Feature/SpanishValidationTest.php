<?php

namespace Tests\Feature;

use Tests\TestCase;

final class SpanishValidationTest extends TestCase
{
    public function test_login_required_fields_are_reported_in_spanish(): void
    {
        $this->postJson('/api/v1/auth/login', [])
            ->assertStatus(422)
            ->assertJsonPath('code', 'VALIDATION_ERROR')
            ->assertJsonPath('message', 'Datos no válidos.')
            ->assertJsonFragment([
                'field' => 'username',
                'issue' => 'El campo usuario es obligatorio.',
            ])
            ->assertJsonFragment([
                'field' => 'password',
                'issue' => 'El campo contraseña es obligatorio.',
            ]);
    }

    public function test_costume_minimum_units_are_reported_in_spanish(): void
    {
        $this->postJson('/api/v1/costumes', [
            'name' => 'Traje de prueba',
            'designer' => 'Taller de pruebas',
            'reference' => 'TEST-001',
            'category_id' => $this->category(),
            'total_units' => 0,
        ], $this->headers())
            ->assertStatus(422)
            ->assertJsonPath('code', 'VALIDATION_ERROR')
            ->assertJsonFragment([
                'field' => 'total_units',
                'issue' => 'El campo unidades totales debe ser mayor o igual a 1.',
            ]);
    }

    public function test_customer_name_length_is_reported_in_spanish(): void
    {
        $this->postJson('/api/v1/customers', [
            'full_name' => str_repeat('A', 201),
            'document_number' => '123456789',
        ], $this->headers())
            ->assertStatus(422)
            ->assertJsonPath('code', 'VALIDATION_ERROR')
            ->assertJsonFragment([
                'field' => 'full_name',
                'issue' => 'El campo nombre completo no debe superar 200 caracteres.',
            ]);
    }

    public function test_operator_password_length_is_reported_in_spanish(): void
    {
        $this->postJson('/api/v1/users', [
            'username' => 'testadvisor',
            'password' => 'short',
            'role' => 'advisor',
        ], $this->headers())
            ->assertStatus(422)
            ->assertJsonPath('code', 'VALIDATION_ERROR')
            ->assertJsonFragment([
                'field' => 'password',
                'issue' => 'El campo contraseña debe tener al menos 12 caracteres.',
            ]);
    }

    public function test_rental_costume_identifier_is_reported_in_spanish(): void
    {
        $this->postJson('/api/v1/rentals', [
            'customer_id' => $this->customer(),
            'items' => [['costume_id' => 'invalid-uuid']],
        ], $this->headers())
            ->assertStatus(422)
            ->assertJsonPath('code', 'VALIDATION_ERROR')
            ->assertJsonFragment([
                'field' => 'items.0.costume_id',
                'issue' => 'El campo traje debe ser un identificador válido.',
            ]);
    }
}
