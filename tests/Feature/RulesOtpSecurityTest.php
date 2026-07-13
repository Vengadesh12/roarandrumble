<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerRuleAcceptance;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RulesOtpSecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('customer_rule_acceptances');
        Schema::dropIfExists('customers');

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact');
            $table->boolean('rules_accepted')->default(false);
            $table->timestamp('rules_accepted_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('customer_rule_acceptances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->unique();
            $table->string('otp')->nullable();
            $table->string('otp_hash')->nullable();
            $table->unsignedTinyInteger('failed_attempts')->default(0);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('otp_sent_at')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        RateLimiter::clear('rules-otp-send:1');
        RateLimiter::clear('rules-otp-verify:1:127.0.0.1');

        config([
            'services.whatsapp.token' => 'test-token',
            'services.whatsapp.endpoint' => 'https://example.test/messages',
        ]);
    }

    public function test_otp_is_hashed_and_can_only_be_verified_once(): void
    {
        Http::fake([
            'https://example.test/messages' => Http::response([], 200),
        ]);

        $customer = Customer::create([
            'name' => 'Test Customer',
            'contact' => '9876543210',
        ]);

        $sendResponse = $this->postJson('/api/rules/send-otp', [
            'customer_id' => $customer->id,
        ]);

        $sendResponse->assertOk()->assertJson(['success' => true]);

        $record = CustomerRuleAcceptance::where('customer_id', $customer->id)->firstOrFail();
        $this->assertNull($record->otp);
        $this->assertNotNull($record->otp_hash);

        $otp = null;
        Http::assertSent(function ($request) use (&$otp) {
            $otp = $request->data()['template']['components'][0]['parameters'][0]['text'];

            return $request->url() === 'https://example.test/messages'
                && $request->hasHeader('Authorization', 'Bearer test-token');
        });

        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp);
        $this->assertTrue(Hash::check($otp, $record->otp_hash));

        $this->postJson('/api/rules/verify-otp', [
            'customer_id' => $customer->id,
            'otp' => $otp,
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'rules_accepted' => true,
        ]);
        $this->assertDatabaseHas('customer_rule_acceptances', [
            'customer_id' => $customer->id,
            'is_verified' => true,
            'otp_hash' => null,
        ]);

        $this->postJson('/api/rules/verify-otp', [
            'customer_id' => $customer->id,
            'otp' => $otp,
        ])->assertUnprocessable()->assertJson(['success' => false]);
    }

    public function test_invalid_otp_attempts_are_limited(): void
    {
        $customer = Customer::create([
            'name' => 'Test Customer',
            'contact' => '9876543210',
        ]);

        CustomerRuleAcceptance::create([
            'customer_id' => $customer->id,
            'otp_hash' => Hash::make('123456'),
            'otp_sent_at' => now(),
            'failed_attempts' => 4,
        ]);

        $this->postJson('/api/rules/verify-otp', [
            'customer_id' => $customer->id,
            'otp' => '654321',
        ])->assertUnprocessable();

        $this->assertDatabaseHas('customer_rule_acceptances', [
            'customer_id' => $customer->id,
            'failed_attempts' => 5,
        ]);

        $this->postJson('/api/rules/verify-otp', [
            'customer_id' => $customer->id,
            'otp' => '123456',
        ])->assertUnprocessable();
    }

    public function test_failed_delivery_invalidates_the_generated_otp(): void
    {
        Http::fake([
            'https://example.test/messages' => Http::failedConnection(),
        ]);

        $customer = Customer::create([
            'name' => 'Test Customer',
            'contact' => '9876543210',
        ]);

        $this->postJson('/api/rules/send-otp', [
            'customer_id' => $customer->id,
        ])->assertStatus(502)->assertJson(['success' => false]);

        $this->assertDatabaseHas('customer_rule_acceptances', [
            'customer_id' => $customer->id,
            'otp_hash' => null,
            'otp_sent_at' => null,
        ]);
    }
}
