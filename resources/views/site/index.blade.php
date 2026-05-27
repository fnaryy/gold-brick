@extends('layouts.app')

@section('title', 'COLD Bricks — музей конструктора и центр развития')

@section('content')
    {{-- ============================================================
         HERO — brand block in Gold Brick style.
         Left: small logo chip + big bicolor title + brand description.
         Right: LEGO character (logochel.png) on a subtle pastel halo.
         ============================================================ --}}
    <section class="relative">
        <div class="max-w-6xl mx-auto px-4 pt-10 pb-16 md:pt-16 md:pb-24 grid md:grid-cols-5 gap-10 items-center">
            {{-- LEFT: brand text --}}
            <div class="md:col-span-3">
                {{-- Logo chip — yellow circle + COLD Bricks wordmark (like Gold Brick PDF). --}}
                <div class="inline-flex items-center gap-3 mb-7">
                    <div class="w-12 h-12 rounded-full bg-gb-yellow flex items-center justify-center shadow-gb-card">
                        <img src="{{ asset('img/logogold.png') }}" alt="" class="w-7 h-7">
                    </div>
                    <div class="leading-tight">
                        <div class="font-display text-xl font-extrabold tracking-tight">
                            <span class="text-gb-ink">GOLD</span><span class="text-gb-coral"> Bricks</span>
                        </div>
                        <div class="text-[11px] font-semibold tracking-[0.18em] uppercase text-gb-mute">
                            музей конструктора · центр развития
                        </div>
                    </div>
                </div>

                {{-- Slogan pill --}}
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white shadow-sm text-[11px] tracking-[0.18em] uppercase text-gb-blue font-semibold mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-gb-coral"></span>
                    Строй, программируй, удивляй!
                </div>

                {{-- Big bicolor headline in Gold Brick style:
                     dark line + coral highlight word + dark line. --}}
                <h1 class="font-display font-extrabold tracking-tight text-gb-ink leading-[1.02] text-4xl sm:text-5xl md:text-[3.5rem]">
                    Музей <span class="text-gb-coral">конструктора</span><br>
                    и&nbsp;образовательная<br>
                    <span class="text-gb-blue">экосистема</span> для&nbsp;детей<span class="text-gb-coral">.</span>
                </h1>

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

            {{-- RIGHT: LEGO character on a coloured halo. --}}
            <div class="md:col-span-2 flex justify-center md:justify-end">
                <div class="relative">
                    {{-- Decorative pastel halo behind the character. --}}
                    <div class="absolute inset-0 -z-10 flex items-center justify-center">
                        <div class="w-72 h-72 md:w-[22rem] md:h-[22rem] rounded-full bg-gb-yellow/70 blur-2xl"></div>
                    </div>
                    <div class="absolute inset-0 -z-10 flex items-end justify-end">
                        <div class="w-44 h-44 md:w-56 md:h-56 rounded-full bg-gb-coral/40 blur-2xl translate-x-6 translate-y-6"></div>
                    </div>

                    <img src="{{ asset('img/logochel.png') }}"
                         alt="LEGO человечек COLD Bricks"
                         class="relative w-64 sm:w-80 md:w-[22rem] drop-shadow-2xl">
                </div>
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
                    <article class="bg-white rounded-3xl overflow-hidden shadow-gb-card hover:shadow-xl transition border border-gb-ink/5 flex flex-col">
                        <div class="aspect-[4/3] bg-gb-bg overflow-hidden">
                            <img src="{{ $event->image_url }}"
                                 alt="{{ $event->title }}"
                                 class="w-full h-full object-cover transition duration-500 hover:scale-105"
                                 loading="lazy">
                        </div>
                        <div class="p-5 flex flex-col gap-3 flex-1">
                            <h3 class="font-display text-xl font-bold text-gb-ink">{{ $event->title }}</h3>
                            <p class="text-gb-mute text-sm leading-relaxed line-clamp-3">{{ $event->short_description }}</p>
                            <div class="mt-auto flex items-center justify-between pt-2">
                                <div class="text-lg font-extrabold text-gb-coral">{{ $event->price_formatted }}</div>
                                <button type="button"
                                        @click="openEvent({{ Js::from($eventPayload) }})"
                                        class="inline-flex items-center gap-1 px-4 py-2 rounded-xl bg-gb-ink text-white text-sm font-semibold hover:bg-gb-blue-dk transition">
                                    Подробнее
                                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10.293 3.293a1 1 0 011.414 0l5 5a1 1 0 010 1.414l-5 5a1 1 0 11-1.414-1.414L13.586 10H4a1 1 0 110-2h9.586l-3.293-3.293a1 1 0 010-1.414z"/></svg>
                                </button>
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
                                <div class="relative">
                                    <img :src="currentImage" :alt="active.title"
                                         class="w-full h-72 md:h-96 object-cover rounded-t-3xl">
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
            </div>
        @endif
    </section>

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
                        <li class="flex items-start gap-2"><span class="text-gb-yellow leading-6">●</span><span>Гибкая отмена в&nbsp;любой момент</span></li>
                    </ul>
                </div>

                <form id="booking-form"
                      method="POST"
                      action="{{ route('booking.store') }}"
                      class="md:col-span-3 p-6 md:p-10 space-y-5">
                    @csrf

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
                openEvent(data) {
                    this.active       = data;
                    this.thumbs       = [data.main, ...(data.gallery || [])].filter(Boolean);
                    this.currentImage = this.thumbs[0] || data.main;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.active = null;
                    document.body.style.overflow = '';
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
    </script>
@endpush
