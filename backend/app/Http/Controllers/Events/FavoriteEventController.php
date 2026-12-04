<?php

namespace App\Http\Controllers\Events;

use App\Http\Controllers\Controller;
use App\Http\Requests\Events\ListFavoriteEventsRequest;
use App\Http\Resources\EventResource;
use App\Services\Events\FavoriteEvents;
use App\Support\Pagination;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FavoriteEventController extends Controller
{
    public function __construct(private FavoriteEvents $favorites) {}

    /**
     * List own favorite events that are still published.
     */
    public function index(ListFavoriteEventsRequest $request): array
    {
        $events = $this->favorites->list(
            $request->user(),
            $request->sortColumn(),
            $request->limit(),
            $request->page(),
        );

        return Pagination::response($events, EventResource::class);
    }

    /**
     * Add a published event to favorites. Repeating the call changes nothing.
     */
    public function store(Request $request, string $id): Response
    {
        $this->favorites->add($request->user(), $id);

        return response()->noContent();
    }

    /**
     * Remove an event from favorites. Repeating the call changes nothing.
     */
    public function destroy(Request $request, string $id): Response
    {
        $this->favorites->remove($request->user(), (int) $id);

        return response()->noContent();
    }
}
