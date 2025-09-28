<?php

//Tests setup for Procrement module

it("can create, list, show, update and delete procurement requests", function () {
    $user = User::first();

    $facility = Facility::factory()->create([
        'landlord_id' => $user->id,
        'name' => 'Main Facility',
        'facility_type_id' => FacilityType::value('id'),
        'country_id' => Country::value('id'),
        'city_id' => City::value('id')
    ]);

    \App\Models\FacilityUser::create([
        'user_id' => $user->id,
        'facility_id' => $facility->id
    ]);

    $attributes = \App\Models\ProcurementRequest::factory()->make([
        'facility_id' => $facility->id
    ])->toArray();

    $res = $this->actingAs($user)
        ->post(route('crm.procurement.requests.store'), $attributes)
        ->assertSuccessful()
        ->json('data');

    expect($res)->message->toBe(__("Procurement Request created successfully."))
        ->procurementRequest->title->toBe($attributes['title']);

    $procurementRequest = $res['procurementRequest'];

    $res = $this->actingAs($user)
        ->get(route('crm.procurement.requests.index'))
        ->assertSuccessful()
        ->json('data');

    expect(count($res))->toBe(1);

    $res = $this->actingAs($user)
        ->get(route('crm.procurement.requests.show', $procurementRequest['id']))
        ->assertSuccessful()
        ->json('data');

    expect($res)->title->toBe($attributes['title']);

    $attributes['title'] = "New Request Title";

    $res = $this->actingAs($user)
        ->put(route('crm.procurement.requests.update', $procurementRequest['id']), $attributes)
        ->assertSuccessful()
        ->json('data');

    expect($res)->message->toBe(__("Procurement Request updated successfully."))
        ->procurementRequest->title->toBe("New Request Title");

    $res = $this->actingAs($user)
        ->delete(route('crm.procurement.requests.destroy', $procurementRequest['id']))
        ->assertSuccessful()
        ->json('data');

    expect($res)->message->toBe(__("Procurement Request deleted successfully."))
        ->and(\App\Models\ProcurementRequest::count())->toBe(0);
});