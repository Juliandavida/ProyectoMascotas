<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_pagina_inicial_muestra_la_portada(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_el_catalogo_publico_es_accesible(): void
    {
        $this->get('/catalogo')->assertOk();
    }
}