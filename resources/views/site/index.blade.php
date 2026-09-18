@extends('layouts.app')

@section('title', 'Голд Брикс — музей конструктора и центр развития')

@section('content')
    {{-- ============================================================
         HERO — brand block in Gold Brick style.
         Left: small logo chip + big bicolor title + brand description.
         Right: LEGO character (logochel.png) on a subtle pastel halo.
         ============================================================ --}}
    {{-- Hero is transparent so the page-wide LEGO brick background (fon.webp,
         set on <body>) shows through across the whole screen. The character PNG
         is transparent, so it sits cleanly on the brick pattern. --}}
    <section class="relative">
        <div class="max-w-6xl mx-auto px-4 pt-10 pb-24 md:pt-16 md:pb-36 grid grid-cols-1 md:grid-cols-5 gap-10 items-center">
            {{-- LEFT: brand text (min-w-0 lets the wide SVG title shrink to fit
                 narrow screens instead of forcing horizontal overflow). --}}
            <div class="md:col-span-3 min-w-0">
                {{-- Slogan pill --}}
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white shadow-sm text-[11px] tracking-[0.18em] uppercase text-gb-blue font-semibold mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-gb-coral"></span>
                    Строй, программируй, удивляй!
                </div>

                {{-- Brand logo chip (kubik icon) + live text in the Bounded font (font-brand),
                     set on a graphite backdrop plate for contrast against the brick background. --}}
                <div class="inline-flex items-center gap-3 sm:gap-4 bg-[#3a3a3c] rounded-3xl pl-4 pr-6 py-3 sm:pl-5 sm:pr-8 sm:py-4 shadow-gb-card">
                    <img src="{{ asset('img/kubik.png') }}"
                         alt="Голд Брикс"
                         width="768" height="683"
                         class="w-12 h-12 sm:w-16 sm:h-16 md:w-20 md:h-20 shrink-0" loading="eager" decoding="async">
                    <h1 class="font-brand font-extrabold leading-[0.95] tracking-tight text-4xl sm:text-5xl md:text-6xl lg:text-7xl m-0">
                        <span class="text-[#F5D133]">Голд</span>&nbsp;<span class="text-white">Брикс</span>
                    </h1>
                </div>

                <p class="mt-6 text-base md:text-lg text-gb-mute leading-relaxed max-w-xl">
                    От&nbsp;коллекции конструктора — к&nbsp;полноценной среде развития:
                    мероприятия, мастер-классы и&nbsp;курсы, в&nbsp;которых дети учатся
                    строить, программировать и&nbsp;удивлять.
                </p>

                {{-- Highlight chips (mirror Gold Brick "ИИ-практика / Мультимедиа / Безопасность"). --}}
                <div class="mt-7 flex flex-wrap gap-2.5">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-gb-yellow text-gb-ink font-semibold text-sm shadow-gb-card">
                        <span class="w-1.5 h-1.5 rounded-full bg-gb-ink/70"></span>
                        Мероприятия
                    </span>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-gb-coral text-white font-semibold text-sm shadow-gb-card">
                        <span class="w-1.5 h-1.5 rounded-full bg-white/80"></span>
                        Мастер-классы
                    </span>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-gb-green text-white font-semibold text-sm shadow-gb-card">
                        <span class="w-1.5 h-1.5 rounded-full bg-white/80"></span>
                        Образование
                    </span>
                </div>

                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="#events"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gb-ink text-white font-semibold shadow-lg hover:bg-gb-blue-dk transition">
                        Посмотреть мероприятия
                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10.293 3.293a1 1 0 011.414 0l5 5a1 1 0 010 1.414l-5 5a1 1 0 11-1.414-1.414L13.586 10H4a1 1 0 110-2h9.586l-3.293-3.293a1 1 0 010-1.414z"/></svg>
                    </a>
                    <a href="#booking"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white text-gb-ink font-semibold shadow hover:shadow-md border border-gb-ink/10 transition">
                        Записаться
                    </a>
                </div>
            </div>

            {{-- RIGHT: LEGO character (transparent PNG → blends into the hero).
                 Kept in its original spot on desktop; hidden on mobile. --}}
            <div class="hidden md:col-span-2 md:flex justify-center md:justify-end">
                <img src="{{ asset('img/logochel1.webp') }}"
                     alt="LEGO человечек Голд Брикс"
                     width="1024" height="1536"
                     class="w-64 sm:w-80 md:w-[22rem] h-auto" loading="lazy" decoding="async">
            </div>
        </div>
    </section>

    {{-- ============================================================
         EVENTS
         ============================================================ --}}
    <section id="events" class="max-w-6xl mx-auto px-4 mt-4 md:mt-8">
        <div class="flex items-end justify-between flex-wrap gap-3 mb-8">
            <div>
                <div class="text-xs tracking-[0.18em] uppercase text-gb-blue font-semibold">Программы</div>
                <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gb-ink mt-1">Наши мероприятия</h2>
            </div>
            <p class="text-gb-mute max-w-md">Выберите занятие и&nbsp;запишите ребёнка в&nbsp;форме ниже. Мы&nbsp;свяжемся для подтверждения.</p>
        </div>

        @if ($events->isEmpty())
            <div class="bg-white border border-gb-ink/10 rounded-2xl p-10 text-center text-gb-mute">
                Скоро мы&nbsp;опубликуем расписание ближайших мероприятий.
            </div>
        @else
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"
                 x-data="eventsCatalog()" x-cloak>
                @foreach ($events as $event)
                    @php
                        // Build the modal payload here (workaround for Blade's
                        // multi-line @json arg parsing inside Alpine attributes).
                        $eventPayload = [
                            'id'      => $event->id,
                            'title'   => $event->title,
                            'price'   => $event->price_formatted,
                            'short'   => $event->short_description,
                            'full'    => $event->full_description,
                            'main'    => $event->image_url,
                            'gallery' => $event->images->map(fn ($i) => $i->image_url)->values()->all(),
                        ];
                    @endphp
                    <article class="bg-white rounded-3xl overflow-hidden shadow-gb-card hover:shadow-xl transition border border-gb-ink/5 flex flex-col cursor-pointer"
                             role="button" tabindex="0"
                             aria-label="Подробнее: {{ $event->title }}"
                             @click="openEvent({{ Js::from($eventPayload) }})"
                             @keydown.enter="openEvent({{ Js::from($eventPayload) }})"
                             @keydown.space.prevent="openEvent({{ Js::from($eventPayload) }})">
                        <div class="aspect-[4/3] bg-gb-bg overflow-hidden">
                            <img src="{{ $event->image_url }}"
                                 alt="{{ $event->title }}"
                                 class="w-full h-full object-cover transition duration-500 hover:scale-105"
                                 loading="lazy" decoding="async">
                        </div>
                        <div class="p-5 flex flex-col gap-3 flex-1">
                            <h3 class="font-display text-xl font-bold text-gb-ink">{{ $event->title }}</h3>
                            <p class="text-gb-mute text-sm leading-relaxed line-clamp-3">{{ $event->short_description }}</p>
                            <div class="mt-auto flex items-center justify-between pt-2">
                                <div class="text-lg font-extrabold text-gb-coral">{{ $event->price_formatted }}</div>
                                <span aria-hidden="true"
                                      class="inline-flex items-center gap-1 px-4 py-2 rounded-xl bg-gb-ink text-white text-sm font-semibold">
                                    Подробнее
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10.293 3.293a1 1 0 011.414 0l5 5a1 1 0 010 1.414l-5 5a1 1 0 11-1.414-1.414L13.586 10H4a1 1 0 110-2h9.586l-3.293-3.293a1 1 0 010-1.414z"/></svg>
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach

                {{-- Modal --}}
                <div x-show="active" x-transition.opacity
                     class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4"
                     @keydown.escape.window="close()"
                     style="display: none">
                    <div class="bg-white max-w-3xl w-full max-h-[90vh] overflow-y-auto rounded-3xl shadow-2xl"
                         @click.outside="close()" x-show="active" x-transition>
                        <template x-if="active">
                            <div>
                                <div class="relative group/photo">
                                    <button type="button"
                                            @click="openLightbox(thumbs.indexOf(currentImage))"
                                            aria-label="Открыть фото на весь экран"
                                            class="block w-full cursor-zoom-in">
                                        <img :src="currentImage" :alt="active.title"
                                             class="w-full h-72 md:h-96 object-cover rounded-t-3xl">
                                    </button>
                                    <div class="absolute bottom-4 right-4 w-9 h-9 rounded-full bg-white/90 shadow flex items-center justify-center pointer-events-none opacity-0 group-hover/photo:opacity-100 transition">
                                        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 4a1 1 0 011-1h4a1 1 0 010 2H5.414L8.707 8.293a1 1 0 11-1.414 1.414L4 6.414V9a1 1 0 01-2 0V5a1 1 0 011-1h0zm14 12a1 1 0 01-1 1h-4a1 1 0 010-2h2.586l-3.293-3.293a1 1 0 111.414-1.414L16 13.586V11a1 1 0 012 0v4a1 1 0 01-1 1z"/></svg>
                                    </div>
                                    <button type="button"
                                            @click="close()"
                                            class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-white">
                                        <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                    </button>
                                </div>

                                <template x-if="thumbs.length > 1">
                                    <div class="px-6 pt-4 flex gap-2 overflow-x-auto">
                                        <template x-for="(img, i) in thumbs" :key="i">
                                            <button type="button" @click="currentImage = img"
                                                    :class="{ 'ring-2 ring-gb-coral': currentImage === img }"
                                                    class="shrink-0 w-20 h-16 rounded-xl overflow-hidden border border-gb-ink/10">
                                                <img :src="img" class="w-full h-full object-cover">
                                            </button>
                                        </template>
                                    </div>
                                </template>

                                <div class="p-6 md:p-8">
                                    <h3 class="font-display text-2xl md:text-3xl font-extrabold text-gb-ink" x-text="active.title"></h3>
                                    <div class="mt-2 text-gb-coral font-extrabold text-lg" x-text="active.price"></div>
                                    <div class="prose prose-slate max-w-none mt-5" x-html="active.full || ('<p>' + active.short + '</p>')"></div>

                                    <div class="mt-8 flex flex-wrap gap-3">
                                        <button type="button"
                                                @click="signupForActive()"
                                                class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gb-ink text-white font-semibold shadow hover:bg-gb-blue-dk transition">
                                            Записаться на это мероприятие
                                        </button>
                                        <button type="button"
                                                @click="close()"
                                                class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gb-bg text-gb-ink font-semibold hover:bg-gb-bg/80 transition">
                                            Закрыть
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Full-screen photo viewer for the event's photos (main image + gallery). --}}
                <div x-show="lightbox" x-transition.opacity x-cloak
                     @keydown.escape.window="closeLightbox()"
                     @keydown.arrow-left.window="lightboxPrev()" @keydown.arrow-right.window="lightboxNext()"
                     class="fixed inset-0 z-[90] flex items-center justify-center bg-slate-900/90 backdrop-blur-sm p-4 select-none"
                     @touchstart="onTouchStart($event)" @touchend="onTouchEnd($event)"
                     style="display: none">
                    <button type="button" @click="closeLightbox()" aria-label="Закрыть"
                            class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-white">
                        <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>

                    <template x-if="thumbs.length > 1">
                        <button type="button" @click.stop="lightboxPrev()" aria-label="Предыдущее"
                                class="absolute left-3 md:left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-white">
                            <svg class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        </button>
                    </template>

                    <div class="flex flex-col items-center gap-3 max-w-full" @click.stop>
                        <img :src="thumbs[lightboxIndex]" :alt="active && active.title"
                             class="max-w-full max-h-[85vh] rounded-2xl shadow-2xl">
                    </div>

                    <template x-if="thumbs.length > 1">
                        <button type="button" @click.stop="lightboxNext()" aria-label="Следующее"
                                class="absolute right-3 md:right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-white">
                            <svg class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        </button>
                    </template>

                    <template x-if="thumbs.length > 1">
                        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-white/80 text-sm font-medium"
                             x-text="(lightboxIndex + 1) + ' / ' + thumbs.length"></div>
                    </template>
                </div>
            </div>
        @endif
    </section>

    {{-- ============================================================
         CONTENT BLOCKS ("плашки") — admin-managed sections (museum, gallery…).
         Each block is shown only when active and ordered in the admin.
         ============================================================ --}}
    @if ($blocks->isNotEmpty())
        <div class="max-w-6xl mx-auto px-4 mt-20 md:mt-28 space-y-16 md:space-y-24">
            @foreach ($blocks as $block)
                <section id="block-{{ $block->id }}">
                    @if ($block->layout === \App\Models\ContentBlock::LAYOUT_GALLERY)
                        {{-- Gallery block ("ряд фотографий"): a swipeable photo row
                             (touch swipe on phones, arrow buttons on desktop) plus a
                             full-screen viewer you can flip through (swipe / arrows / keys). --}}
                        @php $galleryImages = $block->images->map(fn ($i) => ['url' => $i->image_url, 'caption' => $i->caption])->values()->all(); @endphp
                        <div x-data="photoGallery({{ Js::from($galleryImages) }})">
                            <div class="mb-8">
                                @if ($block->eyebrow)
                                    <div class="text-xs tracking-[0.18em] uppercase text-gb-blue font-semibold">{{ $block->eyebrow }}</div>
                                @endif
                                <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gb-ink mt-1">{{ $block->title }}</h2>
                                @if ($block->body)
                                    <div class="prose prose-slate max-w-none mt-4">{!! $block->body !!}</div>
                                @endif
                            </div>

                            @if ($block->images->isNotEmpty())
                                <div class="relative">
                                    {{-- Desktop: scroll the row left (only when the row overflows) --}}
                                    <button type="button" @click="scrollRow(-1)" aria-label="Назад"
                                            :class="{ 'md:!hidden': !overflowing }"
                                            class="hidden md:flex absolute -left-4 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-white shadow-gb-card items-center justify-center text-gb-ink hover:bg-gb-bg transition">
                                        <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </button>

                                    {{-- The swipeable row (native touch scroll + snap). --}}
                                    <div x-ref="row"
                                         class="flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2 -mx-4 px-4 md:mx-0 md:px-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                                        @foreach ($block->images as $img)
                                            <figure class="snap-start shrink-0 w-64 sm:w-72 md:w-80">
                                                <button type="button" @click="open({{ $loop->index }})"
                                                        class="block w-full aspect-[4/3] rounded-2xl overflow-hidden bg-white shadow-gb-card group">
                                                    <img src="{{ $img->image_url }}" alt="{{ $img->caption ?: $block->title }}"
                                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                                         loading="lazy" decoding="async">
                                                </button>
                                                @if ($img->caption)
                                                    <figcaption class="mt-2 text-sm text-gb-mute leading-snug">{{ $img->caption }}</figcaption>
                                                @endif
                                            </figure>
                                        @endforeach
                                    </div>

                                    {{-- Desktop: scroll the row right (only when the row overflows) --}}
                                    <button type="button" @click="scrollRow(1)" aria-label="Вперёд"
                                            :class="{ 'md:!hidden': !overflowing }"
                                            class="hidden md:flex absolute -right-4 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-white shadow-gb-card items-center justify-center text-gb-ink hover:bg-gb-bg transition">
                                        <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                                    </button>
                                </div>

                                {{-- Full-screen viewer: flip with swipe (touch), arrows or ← → keys. --}}
                                <div x-show="lightbox" x-transition.opacity x-cloak
                                     @keydown.escape.window="close()"
                                     @keydown.arrow-left.window="prev()" @keydown.arrow-right.window="next()"
                                     class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-900/90 backdrop-blur-sm p-4 select-none"
                                     @touchstart="onTouchStart($event)" @touchend="onTouchEnd($event)"
                                     style="display: none">
                                    <button type="button" @click="close()" aria-label="Закрыть"
                                            class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-white">
                                        <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                    </button>

                                    <button type="button" @click.stop="prev()" aria-label="Предыдущее"
                                            class="absolute left-3 md:left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-white">
                                        <svg class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </button>

                                    <div class="flex flex-col items-center gap-3 max-w-full" @click.stop>
                                        <img :src="images[index] && images[index].url" :alt="(images[index] && images[index].caption) || '{{ $block->title }}'"
                                             class="max-w-full max-h-[80vh] rounded-2xl shadow-2xl">
                                        <p x-show="images[index] && images[index].caption"
                                           x-text="images[index] && images[index].caption"
                                           class="text-white/90 text-center text-sm md:text-base max-w-2xl px-2"></p>
                                    </div>

                                    <button type="button" @click.stop="next()" aria-label="Следующее"
                                            class="absolute right-3 md:right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/90 shadow flex items-center justify-center hover:bg-white">
                                        <svg class="w-6 h-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                                    </button>

                                    <div class="absolute bottom-5 left-1/2 -translate-x-1/2 text-white/80 text-sm font-medium"
                                         x-text="(index + 1) + ' / ' + images.length"></div>
                                </div>
                            @endif
                        </div>
                    @else
                        {{-- Text block: image + text side by side (image side alternates). --}}
                        <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
                            @if ($block->image)
                                <div class="{{ $loop->even ? 'md:order-2' : '' }} rounded-3xl overflow-hidden shadow-gb-card bg-white">
                                    <img src="{{ $block->image_url }}" alt="{{ $block->title }}"
                                         class="w-full h-full object-cover" loading="lazy" decoding="async">
                                </div>
                            @endif
                            <div class="min-w-0">
                                @if ($block->eyebrow)
                                    <div class="text-xs tracking-[0.18em] uppercase text-gb-blue font-semibold">{{ $block->eyebrow }}</div>
                                @endif
                                <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gb-ink mt-1">{{ $block->title }}</h2>
                                @if ($block->body)
                                    <div class="prose prose-slate max-w-none mt-4 text-gb-mute">{!! $block->body !!}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                </section>
            @endforeach
        </div>
    @endif

    {{-- ============================================================
         BOOKING FORM
         ============================================================ --}}
    <section id="booking" class="max-w-4xl mx-auto px-4 mt-20 md:mt-28">
        <div class="bg-white rounded-3xl shadow-gb-card border border-gb-ink/5 overflow-hidden">
            <div class="grid md:grid-cols-5">
                {{-- Left dark-navy panel: text vertically centered, breathing room on every side. --}}
                <div class="md:col-span-2 bg-gb-ink text-white px-6 py-8 md:px-8 md:py-10 flex flex-col justify-center">
                    <div class="text-[11px] tracking-[0.18em] uppercase font-semibold text-gb-yellow">
                        Запись
                    </div>
                    <h2 class="font-display text-2xl md:text-3xl font-extrabold mt-2 leading-[1.1] tracking-tight">
                        Записаться на&nbsp;мероприятие<span class="text-gb-coral">.</span>
                    </h2>
                    <p class="mt-4 text-white/80 leading-relaxed text-sm md:text-base">
                        Оставьте заявку — администратор свяжется с&nbsp;вами для подтверждения. Это бесплатно и&nbsp;ни&nbsp;к&nbsp;чему не&nbsp;обязывает.
                    </p>
                    <ul class="mt-5 space-y-2 text-sm text-white/90">
                        <li class="flex items-start gap-2"><span class="text-gb-yellow leading-6">●</span><span>Подтверждение на&nbsp;email</span></li>
                        <li class="flex items-start gap-2"><span class="text-gb-yellow leading-6">●</span><span>Напоминания за&nbsp;3 дня и&nbsp;за&nbsp;1 день</span></li>
                    </ul>
                </div>

                <form id="booking-form"
                      method="POST"
                      action="{{ route('booking.store') }}"
                      class="md:col-span-3 p-6 md:p-10 space-y-5">
                    @csrf

                    {{-- City first: it is part of the time-slot availability lookup,
                         so choosing it up-front means the time the user picks later
                         is never re-fetched/reset. --}}
                    <div>
                        <label for="city_id" class="block text-sm font-semibold text-gb-ink mb-1">Город</label>
                        <select id="city_id" name="city_id" required
                                class="w-full px-4 py-3 rounded-xl border border-gb-ink/10 focus:border-gb-blue focus:ring-2 focus:ring-gb-blue/30 bg-white text-gb-ink">
                            <option value="">— выберите —</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="event_id" class="block text-sm font-semibold text-gb-ink mb-1">Мероприятие</label>
                        <select id="event_id" name="event_id" required
                                class="w-full px-4 py-3 rounded-xl border border-gb-ink/10 focus:border-gb-blue focus:ring-2 focus:ring-gb-blue/30 bg-white text-gb-ink">
                            <option value="">— выберите —</option>
                            @foreach ($events as $event)
                                <option value="{{ $event->id }}">{{ $event->title }} — {{ $event->price_formatted }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="date" class="block text-sm font-semibold text-gb-ink mb-1">Дата</label>
                            <input type="text" id="date" name="date" required autocomplete="off"
                                   placeholder="Выберите дату"
                                   class="w-full px-4 py-3 rounded-xl border border-gb-ink/10 focus:border-gb-blue focus:ring-2 focus:ring-gb-blue/30 bg-white text-gb-ink">
                        </div>
                        <div>
                            <label for="time_slot_id" class="block text-sm font-semibold text-gb-ink mb-1">Время</label>
                            <select id="time_slot_id" name="time_slot_id" required
                                    class="w-full px-4 py-3 rounded-xl border border-gb-ink/10 focus:border-gb-blue focus:ring-2 focus:ring-gb-blue/30 bg-white text-gb-ink">
                                <option value="">— выберите —</option>
                                @foreach ($timeSlots as $slot)
                                    <option value="{{ $slot->id }}">{{ $slot->display_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="full_name" class="block text-sm font-semibold text-gb-ink mb-1">ФИО</label>
                        <input type="text" id="full_name" name="full_name" required minlength="2" maxlength="120"
                               class="w-full px-4 py-3 rounded-xl border border-gb-ink/10 focus:border-gb-blue focus:ring-2 focus:ring-gb-blue/30 bg-white text-gb-ink">
                    </div>

                    <div>
                        <label for="school" class="block text-sm font-semibold text-gb-ink mb-1">Учебное заведение</label>
                        <input type="text" id="school" name="school" required minlength="2" maxlength="160"
                               placeholder="Например: Школа № 12, г. Челябинск"
                               class="w-full px-4 py-3 rounded-xl border border-gb-ink/10 focus:border-gb-blue focus:ring-2 focus:ring-gb-blue/30 bg-white text-gb-ink">
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gb-ink mb-1">Email</label>
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 rounded-xl border border-gb-ink/10 focus:border-gb-blue focus:ring-2 focus:ring-gb-blue/30 bg-white text-gb-ink">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gb-ink mb-1">Телефон</label>
                            <input type="tel" id="phone" name="phone" required
                                   placeholder="+7 (___) ___-__-__"
                                   class="w-full px-4 py-3 rounded-xl border border-gb-ink/10 focus:border-gb-blue focus:ring-2 focus:ring-gb-blue/30 bg-white text-gb-ink">
                        </div>
                    </div>

                    <div id="booking-errors" class="hidden bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-sm space-y-1"></div>

                    <button type="submit"
                            id="booking-submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-gb-coral text-white font-semibold shadow-lg hover:brightness-110 disabled:opacity-60 disabled:cursor-not-allowed transition">
                        <span class="submit-label">Отправить заявку</span>
                        <svg class="submit-spinner hidden w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                    </button>

                    <p class="text-xs text-gb-mute leading-relaxed">
                        Отправляя форму, вы&nbsp;соглашаетесь с&nbsp;обработкой персональных данных в&nbsp;объёме, необходимом для&nbsp;обработки заявки.
                    </p>
                </form>
            </div>
        </div>
    </section>

    {{-- ============================================================
         PARTNERS ("Наши партнёры") — admin-managed logo strip at the
         bottom of the page, always a single row. When it doesn't fit
         (many partners, or a narrow phone screen) the row scrolls
         horizontally: native touch scroll on mobile (swipe, stop with a
         finger, tap the one you need) plus arrow buttons on desktop —
         same swipeable-row pattern as the gallery block above.
         Click a logo to open a card with the description and social
         links (VK / website).
         ============================================================ --}}
    @if ($partners->isNotEmpty())
        <section id="partners" class="max-w-6xl mx-auto px-4 mt-20 md:mt-28" x-data="partnersCatalog()" x-cloak>
            <div class="mb-8 text-center">
                <div class="text-xs tracking-[0.18em] uppercase text-gb-blue font-semibold">Сотрудничество</div>
                <h2 class="font-display text-3xl md:text-4xl font-extrabold text-gb-ink mt-1">Наши партнёры</h2>
            </div>

            <div class="relative">
                {{-- Desktop: scroll the row left (only when the row overflows) --}}
                <button type="button" @click="scrollRow(-1)" aria-label="Назад"
                        :class="{ 'md:!hidden': !overflowing }"
                        class="hidden md:flex absolute -left-4 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-white shadow-gb-card items-center justify-center text-gb-ink hover:bg-gb-bg transition">
                    <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                </button>

                {{-- The row itself: native touch scroll + snap, so a swipe can be
                     stopped mid-scroll with a finger and the card under it tapped.
                     Centered when everything fits (few partners); once it overflows
                     the centering is dropped — otherwise the browser clips the start
                     of an overflowing centered flex row and part of it becomes
                     unreachable by scrolling. --}}
                <div x-ref="row"
                     :class="{ 'justify-center': !overflowing }"
                     class="flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-2 -mx-4 px-4 md:mx-0 md:px-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                    @foreach ($partners as $partner)
                        @php
                            $partnerPayload = [
                                'name'        => $partner->name,
                                'logo'        => $partner->logo_url,
                                'description' => $partner->description,
                                'vk'          => $partner->vk_url,
                                'website'     => $partner->website_url,
                            ];
                        @endphp
                        <button type="button"
                                @click="open({{ Js::from($partnerPayload) }})"
                                class="snap-start shrink-0 w-32 sm:w-40 bg-white rounded-2xl border border-gb-ink/5 shadow-gb-card hover:shadow-xl transition p-4 flex flex-col items-center gap-3 text-center">
                            <span class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden bg-gb-bg flex items-center justify-center">
                                <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}"
                                     class="w-full h-full object-contain" loading="lazy" decoding="async">
                            </span>
                            <span class="font-semibold text-gb-ink text-xs sm:text-sm leading-snug line-clamp-2">{{ $partner->name }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- Desktop: scroll the row right (only when the row overflows) --}}
                <button type="button" @click="scrollRow(1)" aria-label="Вперёд"
                        :class="{ 'md:!hidden': !overflowing }"
                        class="hidden md:flex absolute -right-4 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-white shadow-gb-card items-center justify-center text-gb-ink hover:bg-gb-bg transition">
                    <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                </button>
            </div>

            {{-- Partner card modal --}}
            <div x-show="active" x-transition.opacity
                 class="fixed inset-0 z-[80] flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4"
                 @keydown.escape.window="close()"
                 style="display: none">
                <div class="bg-white max-w-md w-full max-h-[90vh] overflow-y-auto rounded-3xl shadow-2xl p-6 md:p-8"
                     @click.outside="close()" x-show="active" x-transition>
                    <template x-if="active">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <span class="w-16 h-16 rounded-xl overflow-hidden bg-gb-bg flex items-center justify-center shrink-0">
                                    <img :src="active.logo" :alt="active.name" class="w-full h-full object-contain">
                                </span>
                                <button type="button" @click="close()" aria-label="Закрыть"
                                        class="w-9 h-9 rounded-full bg-gb-bg flex items-center justify-center hover:bg-gb-bg/70 shrink-0">
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                            </div>

                            <h3 class="font-display text-xl md:text-2xl font-extrabold text-gb-ink mt-4" x-text="active.name"></h3>

                            <p class="mt-3 text-gb-mute text-sm leading-relaxed" style="white-space: pre-line" x-show="active.description" x-text="active.description"></p>

                            {{-- Соцсети/сайт — аккуратные пилюли с иконкой-бейджем,
                                 сгруппированы по центру карточки. --}}
                            <div class="mt-6 flex flex-wrap justify-center gap-3">
                                <template x-if="active.vk">
                                    <a :href="active.vk" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2.5 pl-2.5 pr-5 py-2 rounded-full bg-[#0077FF] text-white text-sm font-semibold shadow-sm hover:shadow-md hover:brightness-105 active:scale-95 transition">
                                        <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-[11px] font-black tracking-tight">VK</span>
                                        ВКонтакте
                                    </a>
                                </template>
                                <template x-if="active.website">
                                    <a :href="active.website" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2.5 pl-2.5 pr-5 py-2 rounded-full bg-gb-ink text-white text-sm font-semibold shadow-sm hover:shadow-md hover:bg-gb-blue-dk active:scale-95 transition">
                                        <span class="w-7 h-7 rounded-full bg-white/15 flex items-center justify-center">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                                                <circle cx="12" cy="12" r="8.5"/>
                                                <ellipse cx="12" cy="12" rx="3.6" ry="8.5"/>
                                                <path d="M3.8 9.5h16.4M3.8 14.5h16.4"/>
                                            </svg>
                                        </span>
                                        Сайт
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        // Provides Alpine state for the event modal and exposes a helper to
        // pre-select an event in the booking form when the user clicks
        // "Записаться на это мероприятие" inside the modal.
        function eventsCatalog() {
            return {
                active: null,
                currentImage: null,
                thumbs: [],
                lightbox: false,
                lightboxIndex: 0,
                _touchX: null,
                openEvent(data) {
                    this.active       = data;
                    this.thumbs       = [data.main, ...(data.gallery || [])].filter(Boolean);
                    this.currentImage = this.thumbs[0] || data.main;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.active = null;
                    this.lightbox = false;
                    document.body.style.overflow = '';
                },
                // Full-screen photo viewer (layered on top of the event modal).
                openLightbox(i) {
                    this.lightboxIndex = i >= 0 ? i : 0;
                    this.lightbox = true;
                },
                closeLightbox() {
                    this.lightbox = false;
                },
                lightboxNext() {
                    if (this.thumbs.length) this.lightboxIndex = (this.lightboxIndex + 1) % this.thumbs.length;
                },
                lightboxPrev() {
                    if (this.thumbs.length) this.lightboxIndex = (this.lightboxIndex - 1 + this.thumbs.length) % this.thumbs.length;
                },
                onTouchStart(e) {
                    this._touchX = e.changedTouches[0].clientX;
                },
                onTouchEnd(e) {
                    if (this._touchX === null) return;
                    const dx = e.changedTouches[0].clientX - this._touchX;
                    if (Math.abs(dx) > 40) {
                        dx < 0 ? this.lightboxNext() : this.lightboxPrev();
                    }
                    this._touchX = null;
                },
                selectEventInForm(id) {
                    const select = document.getElementById('event_id');
                    if (select) {
                        select.value = String(id);
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    document.getElementById('booking')?.scrollIntoView({ behavior: 'smooth' });
                },
                // Combined helper: capture id BEFORE close() (which nulls `active`),
                // pre-select the event in the booking form, then scroll to it.
                signupForActive() {
                    const id = this.active?.id;
                    this.close();
                    if (id != null) {
                        this.selectEventInForm(id);
                    }
                },
            };
        }

        // Swipeable photo gallery ("ряд фотографий"): a scrollable thumbnail row
        // plus a full-screen viewer you can flip through on desktop (arrows / ← →
        // keys) and on phones (touch swipe).
        function photoGallery(images) {
            return {
                images: images || [],
                lightbox: false,
                index: 0,
                overflowing: false,
                _touchX: null,

                init() {
                    this.$nextTick(() => this.measure());
                    window.addEventListener('resize', () => this.measure());
                },
                // Whether the thumbnail row overflows (so arrows are worth showing).
                measure() {
                    const el = this.$refs.row;
                    this.overflowing = !!el && el.scrollWidth > el.clientWidth + 4;
                },

                // Scroll the thumbnail row (desktop arrow buttons).
                scrollRow(dir) {
                    const el = this.$refs.row;
                    if (el) el.scrollBy({ left: dir * Math.max(el.clientWidth * 0.8, 240), behavior: 'smooth' });
                },

                open(i) {
                    this.index = i;
                    this.lightbox = true;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.lightbox = false;
                    document.body.style.overflow = '';
                },
                next() {
                    if (this.images.length) this.index = (this.index + 1) % this.images.length;
                },
                prev() {
                    if (this.images.length) this.index = (this.index - 1 + this.images.length) % this.images.length;
                },

                // Touch swipe inside the full-screen viewer.
                onTouchStart(e) {
                    this._touchX = e.changedTouches[0].clientX;
                },
                onTouchEnd(e) {
                    if (this._touchX === null) return;
                    const dx = e.changedTouches[0].clientX - this._touchX;
                    if (Math.abs(dx) > 40) {
                        dx < 0 ? this.next() : this.prev();
                    }
                    this._touchX = null;
                },
            };
        }

        // Alpine state for the "Наши партнёры" strip: a single swipeable row
        // (same overflow-measuring pattern as photoGallery() above) plus the
        // card modal. Independent of eventsCatalog() so opening a partner
        // card never touches the events modal state.
        function partnersCatalog() {
            return {
                active: null,
                overflowing: false,

                init() {
                    this.$nextTick(() => this.measure());
                    window.addEventListener('resize', () => this.measure());
                },
                // Whether the row overflows (so the desktop arrows are worth showing) —
                // on mobile the row always scrolls natively regardless of this flag.
                measure() {
                    const el = this.$refs.row;
                    this.overflowing = !!el && el.scrollWidth > el.clientWidth + 4;
                },
                // Scroll the row with the desktop arrow buttons.
                scrollRow(dir) {
                    const el = this.$refs.row;
                    if (el) el.scrollBy({ left: dir * Math.max(el.clientWidth * 0.8, 240), behavior: 'smooth' });
                },

                open(data) {
                    this.active = data;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.active = null;
                    document.body.style.overflow = '';
                },
            };
        }
    </script>
@endpush
