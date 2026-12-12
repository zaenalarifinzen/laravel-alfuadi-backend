<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    
    use RefreshDatabase;

    public function testIndex(): void
    {
        $this->view('pages.transaction.index')
            ->assertSee('Index of user transactions');
    }
}
