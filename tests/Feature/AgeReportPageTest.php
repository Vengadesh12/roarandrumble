<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerChild;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgeReportPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_age_report_page_displays_customer_and_children_grouped_by_type(): void
    {
        $user = new User([
            'id' => 1,
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
        ]);
        $customer = Customer::create([
            'name' => 'Jane Doe',
            'contact' => '9876543210',
        ]);

        $child = CustomerChild::create([
            'customer_id' => $customer->id,
            'name' => 'Ava Doe',
            'age' => 1,
            'type' => 'below_2',
        ]);

        $response = $this->actingAs($user)->get(route('agereport'));

        $response->assertOk()
            ->assertSee($customer->name)
            ->assertSee($child->name)
            ->assertSee('Below 2');
    }
}
