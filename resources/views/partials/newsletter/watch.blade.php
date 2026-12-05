{{-- «Árfigyelés» на странице мотоцикла: письмо при снижении цены или продаже. Параметр: $motor --}}
@include('partials.newsletter.assets')

<div class="mb-3">
    <button type="button" class="btn btn-outline-danger btn-sm nl-watch-toggle" data-nl-toggle="nl-watch-{{ $motor->id }}" aria-expanded="false" aria-controls="nl-watch-{{ $motor->id }}">
        <i class="fa-regular fa-bell"></i> Árfigyelés – szólunk, ha csökken az ár
    </button>

    <div class="nl-watch" id="nl-watch-{{ $motor->id }}" hidden>
        <form class="nl-form" action="{{ route('newsletter.subscribe') }}" method="POST" data-newsletter-form novalidate>
            <div class="nl-fields">
                <p>E-mailben értesítjük, ha a(z) <strong>{{ $motor->name }}</strong> ára csökken, vagy ha elkel.</p>
                @include('partials.newsletter.fields', ['source' => 'motor', 'motor' => $motor])
                <div class="nl-row">
                    <label for="nl-watch-email-{{ $motor->id }}" class="visually-hidden">E-mail cím</label>
                    <input type="email" name="email" id="nl-watch-email-{{ $motor->id }}" class="nl-email" placeholder="E-mail cím" autocomplete="email" maxlength="191" required>
                    <button type="submit" class="nl-btn">Kérem</button>
                </div>
                <label class="nl-check">
                    <input type="checkbox" name="wants_new_motors" value="1">
                    Az új motorokról is kérek értesítést
                </label>
                @include('partials.newsletter.consent', ['id' => 'nl-watch-' . $motor->id])
            </div>
            <div class="nl-message" role="status" aria-live="polite"></div>
        </form>
    </div>
</div>
