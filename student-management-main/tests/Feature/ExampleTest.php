<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_redirects_to_student_records(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/students');
    }
}
