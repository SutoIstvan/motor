@extends('adminlte::page')

@section('title', 'Adatkezelési tájékoztató szerkesztése')

@section('css')
<style>
    .note-btn.dropdown-toggle:after { content: none; }
    .note-dropdown-menu { min-width: 200px !important; }
</style>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/lang/summernote-hu-HU.min.js" integrity="sha512-jGhbe/5rvn7nWezY4crH/Qys+oJxOHCv9ACxjyys/pHGN/wbsnQRzBFfe9rHiF5qHKtksFFQ6VljJLH8nfruMw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@stop

@section('content_header')
<h3></h3>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                {{ $error }} <br>
            @endforeach
        </div>
    @endif

    @if (str_contains($gdpr->content, '[kitöltendő'))
        <div class="callout callout-warning">
            <h5><i class="fas fa-exclamation-triangle"></i> Hiányzó adatok</h5>
            <p class="mb-0">
                A tájékoztatóban még vannak <strong>[kitöltendő]</strong> jelölésű részek (pl. cégjegyzékszám, adószám,
                tárhelyszolgáltató, e-mail küldő szolgáltató). Kérjük, töltse ki őket a közzététel előtt.
            </p>
        </div>
    @endif

    <div class="pb-2">
        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title mt-1">Adatkezelési tájékoztató (GDPR) szerkesztése</h3>
                <div class="card-tools">
                    <a href="{{ route('gdpr') }}" target="_blank" class="btn btn-tool text-white">
                        <i class="fas fa-external-link-alt"></i> Megtekintés
                    </a>
                </div>
            </div>
            <form action="{{ route('admin.gdpr.update') }}" method="POST" class="form-horizontal">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="title">Cím</label>
                        <input name="title" id="title" class="form-control" value="{{ old('title', $gdpr->title) }}" maxlength="255" required>
                    </div>

                    <div class="form-group">
                        <label for="gdpr-content">Tartalom</label>
                        <textarea name="content" id="gdpr-content" required>{{ old('content', $gdpr->content) }}</textarea>
                        <small class="form-text text-muted">
                            A kötelező tartalmi elemek (GDPR 13. cikk): adatkezelő neve és elérhetősége; az egyes adatkezelések célja,
                            jogalapja, a kezelt adatok köre és megőrzési ideje; adatfeldolgozók / címzettek; harmadik országba továbbítás;
                            az érintett jogai (hozzáférés, helyesbítés, törlés, korlátozás, hordozhatóság, tiltakozás, hozzájárulás visszavonása);
                            panasz a NAIH-nál; automatizált döntéshozatal. A „Hatályos” dátum mentéskor automatikusan frissül.
                        </small>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Mentés</button>
                    <a href="{{ route('admin.index') }}" class="btn btn-default float-right">Mégse</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        $('#gdpr-content').summernote({
            height: 600,
            lang: 'hu-HU',
            styleTags: ['p', 'h4', 'h5'],
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['codeview']]
            ]
        });
    </script>

@stop
