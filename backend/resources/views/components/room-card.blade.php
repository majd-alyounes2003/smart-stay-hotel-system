@props(['room', 'free' => null])
<article class="room-card h-100" data-reveal>
    <a href="{{ route('rooms.show', $room) }}" class="room-card-media" tabindex="-1" aria-hidden="true">
        @if($room->image_url)
            <img src="{{ img_url($room->image_url, 800) }}" srcset="{{ img_srcset($room->image_url, [480, 800, 1200]) }}"
                 sizes="(min-width: 992px) 33vw, (min-width: 768px) 50vw, 100vw" {{ tm_attr('alt', $room, 'name') }}
                 loading="lazy" decoding="async" width="800" height="600">
        @endif
        <span class="price-tag">{{ t('rooms.from_price', ['price' => money($room->price_per_night)]) }}</span>
    </a>
    <div class="room-card-body">
        <h3 class="room-card-title"><a href="{{ route('rooms.show', $room) }}">{{ tm($room, 'name') }}</a></h3>
        {{ tm($room, 'description', 'p', 'room-card-text') }}
        <ul class="room-meta">
            <li><i class="bi bi-people"></i> {{ t('rooms.capacity', ['count' => $room->capacity]) }}</li>
            @if(! is_null($free))
                <li class="{{ $free ? 'text-success-lux' : 'text-muted' }}"><i class="bi bi-calendar-check"></i>
                    {{ $free ? t('rooms.free_tonight', ['count' => $free]) : t('rooms.full_tonight') }}</li>
            @endif
        </ul>
        <div class="room-card-actions">
            <a href="{{ route('rooms.show', $room) }}" class="link-arrow">{{ t('common.details') }} <i class="bi bi-arrow-right flip-rtl"></i></a>
            <a href="{{ route('booking', ['room' => $room->id]) }}" class="btn btn-outline-wine btn-sm">{{ t('common.book') }}</a>
        </div>
    </div>
</article>
