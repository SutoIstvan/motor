{{-- Блок подписки внизу главной: email + необязательные фильтры (márka, kivitel, max ár). Параметры: $brands, $categories --}}
@include('partials.newsletter.assets')

<section class="nl-home" data-aos="fade-up">
    <div class="container">
        <div class="nl-card">
            <div class="text-center mb-4">
                <h6>Értesítés új motorokról</h6>
                <h2>Legyen az első, aki látja az új motort!</h2>
                <p class="mb-0">A jó motorok gyorsan gazdára találnak. Adja meg e-mail címét, és szólunk, amint új motor érkezik – ha szeretné, csak az Önt érdeklő márkákról.</p>
            </div>

            <form class="nl-form" action="{{ route('newsletter.subscribe') }}" method="POST" data-newsletter-form novalidate>
                <div class="nl-fields">
                    @include('partials.newsletter.fields', ['source' => 'home'])
                    <div class="nl-row">
                        <label for="nl-home-email" class="visually-hidden">E-mail cím</label>
                        <input type="email" name="email" id="nl-home-email" class="nl-email" placeholder="E-mail cím" autocomplete="email" maxlength="191" required>
                        <button type="submit" class="nl-btn">Feliratkozom</button>
                    </div>

                    <button type="button" class="nl-filters-toggle" data-nl-toggle="nl-home-filters" aria-expanded="false" aria-controls="nl-home-filters">
                        Csak bizonyos motorok érdekelnek (márka, kivitel, ár)
                    </button>
                    <div id="nl-home-filters" class="nl-filters" hidden>
                        <select name="brand_ids[]" aria-label="Márka">
                            <option value="">Minden márka</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                        <select name="category_ids[]" aria-label="Kivitel">
                            <option value="">Minden kivitel</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="max_price" min="0" step="100000" placeholder="Max. ár (Ft)" aria-label="Maximális ár forintban">
                    </div>

                    @include('partials.newsletter.consent', ['id' => 'nl-home'])
                </div>
                <div class="nl-message" role="status" aria-live="polite"></div>
            </form>
        </div>
    </div>
</section>
