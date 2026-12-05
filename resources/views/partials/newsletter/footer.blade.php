{{-- Подписка в футере (все страницы). --}}
@include('partials.newsletter.assets')

<div class="nl-footer">
    <div class="row align-items-center">
        <div class="col-lg-5 mb-3 mb-lg-0">
            <h4>Ne maradjon le az új motorokról!</h4>
            <p class="nl-lead">Iratkozzon fel, és e-mailben értesítjük, amint új motor érkezik.</p>
        </div>
        <div class="col-lg-7">
            <form class="nl-form" action="{{ route('newsletter.subscribe') }}" method="POST" data-newsletter-form novalidate>
                <div class="nl-fields">
                    @include('partials.newsletter.fields', ['source' => 'footer'])
                    <div class="nl-row">
                        <label for="nl-footer-email" class="visually-hidden">E-mail cím</label>
                        <input type="email" name="email" id="nl-footer-email" class="nl-email" placeholder="E-mail cím" autocomplete="email" maxlength="191" required>
                        <button type="submit" class="nl-btn">Feliratkozom</button>
                    </div>
                    @include('partials.newsletter.consent', ['id' => 'nl-footer'])
                </div>
                <div class="nl-message" role="status" aria-live="polite"></div>
            </form>
        </div>
    </div>
</div>
