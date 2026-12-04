<?php

namespace App\Http\Requests\Events;

use App\Http\Requests\ListRequest;

class ListFavoriteEventsRequest extends ListRequest
{
    protected function sortable(): array
    {
        return ['addedAt' => 'favorite_events.created_at', 'startsAt' => 'events.starts_at'];
    }

    protected function defaultSort(): string
    {
        return '-addedAt';
    }
}
