<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_central_domain_root_redirects_to_super_admin(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/super');
    }
}
