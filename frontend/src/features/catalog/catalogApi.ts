import { api } from '../../api/client'
import type { CatalogEvent, EventDetails, Paginated } from '../../api/types'

export const PAGE_SIZE = 9

export interface CatalogFilters {
  q?: string
  city?: string
  category?: string
  from?: string
  to?: string
  /** Already in grosze, unlike the PLN text the user types. */
  price_max?: number
  sort?: string
  page?: number
}

export const eventsKey = ['events']

export function fetchEvents(filters: CatalogFilters): Promise<Paginated<CatalogEvent>> {
  return api.get<Paginated<CatalogEvent>>('/api/events', { ...filters, limit: PAGE_SIZE })
}

export function fetchEvent(id: string): Promise<EventDetails> {
  return api.get<EventDetails>(`/api/events/${id}`)
}

export const favoritesKey = ['favorites']

const FAVORITES_PAGE_SIZE = 9

export function fetchFavorites(page: number): Promise<Paginated<CatalogEvent>> {
  return api.get<Paginated<CatalogEvent>>('/api/favorites', { page, limit: FAVORITES_PAGE_SIZE })
}

/** Safe to repeat; 404 when the event is not published. */
export function addFavorite(eventId: number): Promise<void> {
  return api.put<void>(`/api/events/${eventId}/favorite`)
}

/** Safe to repeat. */
export function removeFavorite(eventId: number): Promise<void> {
  return api.delete<void>(`/api/events/${eventId}/favorite`)
}
