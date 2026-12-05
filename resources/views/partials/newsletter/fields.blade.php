{{-- Служебные поля каждой формы подписки. Параметры: $source, $motor (необязательно). --}}
@csrf
<input type="hidden" name="source" value="{{ $source }}">
@isset($motor)
    <input type="hidden" name="motor_id" value="{{ $motor->id }}">
@endisset
{{-- ловушка для ботов: скрыта от людей и от экранных дикторов --}}
<div class="nl-hp" aria-hidden="true">
    <label>Weboldal <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
</div>
