import { Link } from 'react-router-dom'
import { Badge } from '@/components/ui/badge'
import { Card, CardContent, CardFooter, CardHeader } from '@/components/ui/card'
import type { CatalogEvent } from '../../api/types'
import { formatDateTime } from '../../lib/dates'
import { formatPrice } from '../../lib/money'

export function EventCard({ event }: { event: CatalogEvent }) {
  const prices = (event.ticketTypes ?? []).map((ticketType) => ticketType.price)

  return (
    <li>
      <Card className="h-full gap-3 py-5">
        <CardHeader className="gap-3 px-5">
          <Badge variant="secondary">{event.category}</Badge>
          <h2 className="font-semibold leading-snug break-words">
            <Link className="hover:underline underline-offset-4" to={`/events/${event.id}`}>
              {event.title}
            </Link>
          </h2>
        </CardHeader>

        <CardContent className="grid gap-1 px-5 text-sm text-muted-foreground">
          <p>{formatDateTime(event.startsAt, event.timezone)}</p>
          <p>
            {event.venue}, {event.city}
          </p>
        </CardContent>

        {prices.length > 0 && (
          <CardFooter className="mt-auto px-5 text-sm font-semibold">
            od {formatPrice(Math.min(...prices))}
          </CardFooter>
        )}
      </Card>
    </li>
  )
}
