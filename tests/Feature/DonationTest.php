<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['ecocycle.photo_disk' => 'public']);
    }

    private function donor(): User
    {
        return User::factory()->create(['role' => 'donor']);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'photo'         => UploadedFile::fake()->image('shirt.jpg', 600, 600),
            'category'      => 'Kemeja',
            'material'      => 'Katun',
            'weight_kg'     => '0.4',
            'ai_prediction' => 'wearable',
            'ai_confidence' => '91.5',
            'condition'     => 'wearable',
            'phone'         => '+62 812 0000',
            'city'          => 'Jakarta',
            'method'        => 'dropoff',
            'notes'         => 'Weekend please',
        ], $overrides);
    }

    public function test_donor_can_open_the_donate_page(): void
    {
        $this->actingAs($this->donor())->get('/donate')
            ->assertOk()
            ->assertSee('Register your donation');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/donate')->assertRedirect('/login');
    }

    public function test_admin_and_craftsman_cannot_open_the_donate_page(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/donate')->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'craftsman']))->get('/donate')->assertForbidden();
    }

    public function test_confident_wearable_item_goes_to_donation_with_claim(): void
    {
        $user = $this->donor();

        $response = $this->actingAs($user)->post('/donate', $this->payload());

        $item = Item::first();
        $response->assertRedirect(route('donations.show', $item));
        $this->assertSame('donation', $item->status);
        $this->assertSame('Layak Pakai', $item->ai_prediction);
        $this->assertEquals(91.5, (float) $item->ai_confidence);
        $this->assertSame($user->id, $item->user_id);
        $this->assertSame('pending', $item->donationClaim->status);
        $this->assertSame('Jakarta', $item->donationClaim->city);
        $this->assertCount(1, Storage::disk('public')->files('items'));
        // Impact is NOT calculated on submission
        $this->assertNull($item->impactLog);
    }

    public function test_confident_damaged_item_goes_to_upcycle_without_claim(): void
    {
        $this->actingAs($this->donor())->post('/donate', $this->payload([
            'ai_prediction' => 'damaged', 'condition' => 'damaged',
            'city' => null, 'method' => null,
        ]));

        $item = Item::first();
        $this->assertSame('upcycle', $item->status);
        $this->assertSame('Rusak', $item->ai_prediction);
        $this->assertNull($item->donationClaim);
    }

    public function test_user_can_correct_a_confident_prediction(): void
    {
        $this->actingAs($this->donor())->post('/donate', $this->payload([
            'ai_prediction' => 'damaged', 'ai_confidence' => '85', 'condition' => 'wearable',
        ]));

        $item = Item::first();
        $this->assertSame('donation', $item->status);
        $this->assertSame('Rusak', $item->ai_prediction); // original AI prediction is kept
    }

    public function test_low_confidence_goes_to_admin_review(): void
    {
        $this->actingAs($this->donor())->post('/donate', $this->payload(['ai_confidence' => '69.99']));

        $item = Item::first();
        $this->assertSame('pending_review', $item->status);
        $this->assertSame('pending_review', $item->donationClaim->status);
    }

    public function test_exactly_seventy_percent_is_not_sent_to_review(): void
    {
        $this->actingAs($this->donor())->post('/donate', $this->payload(['ai_confidence' => '70']));

        $this->assertSame('donation', Item::first()->status);
    }

    public function test_missing_ai_result_goes_to_admin_review(): void
    {
        $this->actingAs($this->donor())->post('/donate', $this->payload([
            'ai_prediction' => '', 'ai_confidence' => '',
        ]));

        $item = Item::first();
        $this->assertSame('pending_review', $item->status);
        $this->assertNull($item->ai_prediction);
    }

    public function test_wearable_requires_city_and_method(): void
    {
        $this->actingAs($this->donor())
            ->from('/donate')
            ->post('/donate', $this->payload(['city' => '', 'method' => '']))
            ->assertRedirect('/donate')
            ->assertSessionHasErrors(['city', 'method']);

        $this->assertSame(0, Item::count());
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->actingAs($this->donor())
            ->post('/donate', $this->payload([
                'photo' => UploadedFile::fake()->create('file.pdf', 100, 'application/pdf'),
                'category' => 'Unknown',
                'weight_kg' => '0',
                'ai_confidence' => '150',
            ]))
            ->assertSessionHasErrors(['photo', 'category', 'weight_kg', 'ai_confidence']);
    }

    public function test_donor_cannot_view_another_donors_item(): void
    {
        $owner = $this->donor();
        $this->actingAs($owner)->post('/donate', $this->payload());
        $item = Item::first();

        $this->actingAs($owner)->get(route('donations.show', $item))->assertOk()->assertSee('Jakarta');
        $this->actingAs($this->donor())->get(route('donations.show', $item))->assertForbidden();
    }
}