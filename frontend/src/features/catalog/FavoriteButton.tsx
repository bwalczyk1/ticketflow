import { useMutation, useQueryClient } from '@tanstack/react-query'
import { Heart } from 'lucide-react'
import { toast } from 'sonner'
import { Button } from '@/components/ui/button'
import type { EventDetails } from '../../api/types'
import { ErrorBanner } from '../../components/ErrorBanner'
import { addFavorite, eventsKey, favoritesKey, removeFavorite } from './catalogApi'

/** Adds the event to the attendee's favorites or removes it; hidden for guests and other roles. */
export function FavoriteButton({ event }: { event: EventDetails }) {
  const queryClient = useQueryClient()

  const mutation = useMutation({
    mutationFn: () => (event.isFavorite ? removeFavorite(event.id) : addFavorite(event.id)),
    onSuccess: () => toast.success(event.isFavorite ? 'Usunięto z obserwowanych.' : 'Dodano do obserwowanych.'),
    onSettled: () =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: eventsKey }),
        queryClient.invalidateQueries({ queryKey: favoritesKey }),
      ]),
  })

  if (event.isFavorite === null) {
    return null
  }

  return (
    <div className="mt-4 grid gap-2">
      <ErrorBanner error={mutation.error} />

      <Button
        variant="outline"
        className="w-fit"
        aria-pressed={event.isFavorite}
        disabled={mutation.isPending}
        onClick={() => mutation.mutate()}
      >
        <Heart className={event.isFavorite ? 'fill-current text-red-600' : undefined} />
        {event.isFavorite ? 'Obserwujesz' : 'Obserwuj'}
      </Button>
    </div>
  )
}
