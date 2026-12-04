<?php

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;

beforeEach(function () {
    $this->travelTo('2026-12-04 12:00:00');

    $this->attendee = User::factory()->create();
    $this->event = Event::factory()->published()->create(['title' => 'Jazz w Piwnicy']);
});

it('adds an event to favorites once, however many times it is called', function () {
    $this->actingAs($this->attendee);

    $this->putJson("/api/events/{$this->event->id}/favorite")->assertNoContent();
    $this->putJson("/api/events/{$this->event->id}/favorite")->assertNoContent();

    $this->assertDatabaseCount('favorite_events', 1);
    $this->assertDatabaseHas('favorite_events', ['user_id' => $this->attendee->id, 'event_id' => $this->event->id]);
});

it('removes an event from favorites and treats a repeated removal as done', function () {
    $this->attendee->favoriteEvents()->attach($this->event->id);

    $this->actingAs($this->attendee);

    $this->deleteJson("/api/events/{$this->event->id}/favorite")->assertNoContent();
    $this->deleteJson("/api/events/{$this->event->id}/favorite")->assertNoContent();

    $this->assertDatabaseEmpty('favorite_events');
});

it('accepts only published events', function () {
    $draft = Event::factory()->draft()->create();

    $this->actingAs($this->attendee);

    $this->putJson("/api/events/{$draft->id}/favorite")->assertNotFound();
    $this->putJson('/api/events/999999/favorite')->assertNotFound();
});

it('lists own favorites, most recently added first', function () {
    $older = Event::factory()->published()->create();
    $this->attendee->favoriteEvents()->attach($older->id);

    $this->travel(1)->minutes();
    $this->attendee->favoriteEvents()->attach($this->event->id);

    $someoneElse = User::factory()->create();
    $someoneElse->favoriteEvents()->attach(Event::factory()->published()->create()->id);

    $this->actingAs($this->attendee)
        ->getJson('/api/favorites')
        ->assertOk()
        ->assertJsonPath('data.*.id', [$this->event->id, $older->id])
        ->assertJsonPath('data.0.title', 'Jazz w Piwnicy')
        ->assertJsonPath('meta', ['page' => 1, 'limit' => 20, 'total' => 2, 'totalPages' => 1]);
});

it('hides favorites whose event is no longer published', function () {
    $this->attendee->favoriteEvents()->attach($this->event->id);
    $this->event->forceFill(['status' => EventStatus::Cancelled])->save();

    $this->actingAs($this->attendee)
        ->getJson('/api/favorites')
        ->assertOk()
        ->assertJsonCount(0, 'data');
});

it('tells a signed-in attendee on the event page whether the event is a favorite', function () {
    $this->getJson("/api/events/{$this->event->id}")->assertJsonPath('isFavorite', null);

    $this->actingAs($this->attendee);

    $this->getJson("/api/events/{$this->event->id}")->assertJsonPath('isFavorite', false);

    $this->attendee->favoriteEvents()->attach($this->event->id);

    $this->getJson("/api/events/{$this->event->id}")->assertJsonPath('isFavorite', true);
});

it('checks favorites in the order 401, 403 role, 404', function () {
    $this->putJson('/api/events/999999/favorite')->assertUnauthorized();
    $this->getJson('/api/favorites')->assertUnauthorized();

    $this->actingAs(User::factory()->organizer()->create());

    $this->putJson('/api/events/999999/favorite')->assertForbidden();
    $this->getJson('/api/favorites')->assertForbidden();

    $this->actingAs($this->attendee);

    $this->putJson('/api/events/999999/favorite')->assertNotFound();
});
