{{-- Согласие (GDPR, ст. 6(1)(a)): обязательная галочка, без предварительной отметки. Параметр: $id --}}
<label class="nl-consent" for="{{ $id }}-consent">
    <input type="checkbox" name="consent" value="1" id="{{ $id }}-consent" required>
    <span>
        Hozzájárulok, hogy a Márka Motorcenter e-mailben értesítsen. Az
        <a href="{{ route('gdpr') }}" target="_blank">adatkezelési tájékoztatót</a> elolvastam.
        Bármikor leiratkozhatok a levelek alján található linkkel.
    </span>
</label>
<div class="nl-turnstile"></div>
