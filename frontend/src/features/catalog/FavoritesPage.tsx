import { useQuery } from '@tanstack/react-query'
import { Link } from 'react-router-dom'
import { PAGE_TITLE } from '@/lib/styles'
import { ErrorBanner } from '../../components/ErrorBanner'
import { EmptyList, Pagination } from '../../components/Pagination'
import { LoadingPage, RefreshingArea } from '../../components/StatusPages'
import { usePageParam } from '../../lib/urlParams'
import { favoritesKey, fetchFavorites } from './catalogApi'
import { EventCard } from './EventCard'

export function FavoritesPage() {
  const [page, changePage] = usePageParam()

  const { data, error, isPending, isPlaceholderData } = useQuery({
    queryKey: [...favoritesKey, page],
    queryFn: () => fetchFavorites(page),
    placeholderData: (previous) => previous,
  })

  return (
    <section>
      <h1 className={`${PAGE_TITLE} mb-6`}>Obserwowane wydarzenia</h1>

      <ErrorBanner error={error} />

      {isPending && !error && <LoadingPage />}

      <RefreshingArea active={isPlaceholderData}>
        {data && data.data.length === 0 && (
          <EmptyList meta={data.meta} onPageChange={changePage}>
            <p className="text-muted-foreground">
              Nie obserwujesz żadnych wydarzeń.{' '}
              <Link className="underline" to="/">
                Przeglądaj wydarzenia
              </Link>
            </p>
          </EmptyList>
        )}

        {data && data.data.length > 0 && (
          <>
            <ul className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
              {data.data.map((event) => (
                <EventCard key={event.id} event={event} />
              ))}
            </ul>
            <Pagination meta={data.meta} onPageChange={changePage} />
          </>
        )}
      </RefreshingArea>
    </section>
  )
}
