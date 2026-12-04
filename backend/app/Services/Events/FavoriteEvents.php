<?php

namespace App\Services\Events;

use App\Enums\EventStatus;
use App\Enums\Role;
use App\Models\Event;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Events an attendee marked to come back to. Only published events can be added, and an event
 * that stops being published drops out of the list, but stays saved in case it is published again.
 */
class FavoriteEvents
{
    private const EVENT_COLUMNS = [
        'events.id', 'events.title', 'events.description', 'events.venue', 'events.city', 'events.category',
        'events.timezone', 'events.starts_at', 'events.ends_at', 'events.status',
    ];

    private const TICKET_TYPES = 'ticketTypes:id,event_id,name,price,quantity,sold,held';

    /**
     * The primary key (user_id, event_id) keeps one row, so adding twice is safe to repeat.
     *
     * @throws ModelNotFoundException
     */
    public function add(User $user, string $eventId): void
    {
        $event = Event::query()->where('status', EventStatus::Published)->findOrFail($eventId, ['id']);

        try {
            $user->favoriteEvents()->attach($event->id);
        } catch (UniqueConstraintViolationException) {
            // Already a favorite.
        }
    }

    /**
     * Removing an event that is not a favorite changes nothing, so the call is safe to repeat.
     */
    public function remove(User $user, int $eventId): void
    {
        $user->favoriteEvents()->detach($eventId);
    }

    /**
     * @param  array{0: string, 1: 'asc'|'desc'}  $sort
     * @return LengthAwarePaginator<int, Event>
     */
    public function list(User $user, array $sort, int $limit, int $page): LengthAwarePaginator
    {
        return $user->favoriteEvents()
            ->with(self::TICKET_TYPES)
            ->where('events.status', EventStatus::Published)
            ->orderBy(...$sort)
            ->orderBy('events.id')
            ->paginate(perPage: $limit, columns: self::EVENT_COLUMNS, page: $page);
    }

    /**
     * `null` for guests and for other roles, who cannot have favorites.
     */
    public function isFavorite(?User $user, int $eventId): ?bool
    {
        if ($user?->role !== Role::Attendee) {
            return null;
        }

        return $user->favoriteEvents()->whereKey($eventId)->exists();
    }
}
