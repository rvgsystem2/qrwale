<?php

use App\Models\Business;
use App\Models\BusinessRequest as PendingBusiness;
use App\Models\BusinessTemplate;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->withoutVite();
    $this->owner = User::factory()->create();
    foreach (['view business', 'create business', 'edit business'] as $permission) {
        $this->owner->givePermissionTo(Permission::findOrCreate($permission, 'web'));
    }
    $this->actingAs($this->owner);
    $this->groupUrl = 'https://chat.whatsapp.com/ExampleInvite123';
    $this->templateId = BusinessTemplate::where('is_active', true)->value('id');
});

it('saves and clears a group invite through create and edit', function () {
    $data = [
        'business_template_id' => $this->templateId,
        'bussiness_name' => 'Group Link Shop',
        'whatsapp_group_url' => $this->groupUrl,
    ];
    $this->post(route('business.store'), $data)->assertRedirect(route('business.index'));
    $business = Business::where('bussiness_name', 'Group Link Shop')->firstOrFail();
    expect($business->whatsapp_group_url)->toBe($this->groupUrl);

    $data['whatsapp_group_url'] = '';
    $this->post(route('business.update', $business), $data)->assertRedirect(route('business.index'));
    expect($business->fresh()->whatsapp_group_url)->toBeNull();
});

it('rejects invalid group destinations', function (string $url) {
    $this->postJson(route('business.store'), [
        'business_template_id' => $this->templateId,
        'bussiness_name' => 'Invalid Group',
        'whatsapp_group_url' => $url,
    ])->assertUnprocessable()->assertJsonValidationErrors('whatsapp_group_url');
})->with([
    'https://example.com/group',
    'http://chat.whatsapp.com/Invite123',
    'https://chat.whatsapp.com.evil.example/Invite123',
    'javascript:alert(1)',
    'https://chat.whatsapp.com/',
]);

it('retains the group invite from public registration through approval', function () {
    $this->post(route('public.business.store'), [
        'bussiness_name' => 'Pending Group Shop',
        'whatsapp_group_url' => $this->groupUrl,
    ])->assertRedirect(route('business.thanks'));
    $pending = PendingBusiness::where('bussiness_name', 'Pending Group Shop')->firstOrFail();
    expect($pending->whatsapp_group_url)->toBe($this->groupUrl);
    $this->owner->assignRole(Role::findOrCreate('Super Admin', 'web'));
    $this->post(route('admin.business_requests.approve', $pending))->assertRedirect();
    $this->assertDatabaseHas('businesses', [
        'bussiness_name' => 'Pending Group Shop',
        'whatsapp_group_url' => $this->groupUrl,
    ]);
});

it('keeps searches restricted to the current owner', function () {
    $own = Business::create(['user_id' => $this->owner->id, 'bussiness_name' => 'Matching Own Shop']);
    $other = User::factory()->create(['name' => 'Matching Other Owner']);
    Business::create(['user_id' => $other->id, 'bussiness_name' => 'Matching Private Shop']);
    $this->get(route('business.index', ['search' => 'Matching']))->assertOk()
        ->assertViewHas('businesses', fn ($rows) => $rows->pluck('id')->all() === [$own->id]);
});

it('searches customer contact fields and owner details', function (string $term) {
    $this->owner->update(['name' => 'Customer Unique Person']);
    $own = Business::create([
        'user_id' => $this->owner->id,
        'bussiness_name' => 'Distinct Test Shop',
        'contact_person' => 'Unique Contact',
        'mobile_number' => '9123456789',
        'email' => 'shop@example.test',
        'custum_url' => 'unique-shop-slug',
    ]);
    $this->get(route('business.index', ['search' => $term]))->assertOk()
        ->assertViewHas('businesses', fn ($rows) => $rows->pluck('id')->all() === [$own->id]);
})->with(['Unique Contact', '9123456789', 'shop@example.test', 'unique-shop-slug', 'Customer Unique Person']);

it('allows super admins to search across owners', function () {
    $this->owner->assignRole(Role::findOrCreate('Super Admin', 'web'));
    $other = User::factory()->create();
    $business = Business::create(['user_id' => $other->id, 'bussiness_name' => 'Other Customer Shop']);
    $this->get(route('business.index', ['search' => 'Other Customer']))->assertOk()
        ->assertViewHas('businesses', fn ($rows) => $rows->pluck('id')->all() === [$business->id]);
});

it('renders the review first and group invite on every profile design', function (string $view) {
    $business = Business::create([
        'bussiness_name' => 'Profile Test Shop',
        'user_id' => $this->owner->id,
        'whatsapp_group_url' => $this->groupUrl,
        'review_url' => 'https://example.test/review',
    ]);
    $html = view($view, compact('business'))->render();
    expect($html)->toContain('Join WhatsApp Group', $this->groupUrl, 'https://example.test/review');
    expect(substr_count($html, 'data-track="review"'))->toBe(1);
    expect(strpos($html, 'Rate &amp; Review'))->toBeLessThan(strpos($html, 'Profile Test Shop', strpos($html, '<body')));
})->with([
    'business.qr_page', 'business.templates.first', 'business.templates.classic',
    'business.templates.solar', 'business.templates.jewellery',
]);

it('hides the group button when empty and falls back to the internal rating form', function () {
    $business = Business::create(['bussiness_name' => 'No Group Shop']);
    $html = view('business.partials.profile-actions', compact('business'))->render();
    expect($html)->not->toContain('Join WhatsApp Group');
    expect($html)->toContain(route('business.rating', $business->id));
});

it('tracks group clicks separately from WhatsApp messages', function () {
    $business = Business::create(['bussiness_name' => 'Click Test Shop']);
    $this->postJson(route('business.trackClick', $business), ['platform' => 'whatsapp_group'])
        ->assertOk()->assertJsonPath('clicks.whatsapp_group', 1);
    expect($business->fresh()->social_clicks)->toBe(['whatsapp_group' => 1]);
});
