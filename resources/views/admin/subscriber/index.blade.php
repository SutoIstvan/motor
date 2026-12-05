@extends('adminlte::page')

@section('title', 'Hírlevél')

@section('content_header')
    <h1>Hírlevél – feliratkozók</h1>
@stop

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            {{ session('error') }}
        </div>
    @endif

    {{-- статистика --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $stats['active'] }}</h3>
                    <p>Aktív feliratkozó <small>(+{{ $stats['last_30_days'] }} / 30 nap)</small></p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $stats['new_motors'] }}</h3>
                    <p>Kér értesítést új motorokról</p>
                </div>
                <div class="icon"><i class="fas fa-motorcycle"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $stats['watchers'] }}</h3>
                    <p>Figyel legalább egy árat</p>
                </div>
                <div class="icon"><i class="fas fa-bell"></i></div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $stats['unsubscribed'] }}</h3>
                    <p>Leiratkozott</p>
                </div>
                <div class="icon"><i class="fas fa-user-slash"></i></div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- список --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <form method="GET" class="form-inline">
                        <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                            <option value="active" @selected($status === 'active')>Aktív</option>
                            <option value="unsubscribed" @selected($status === 'unsubscribed')>Leiratkozott</option>
                            <option value="all" @selected($status === 'all')>Mind</option>
                        </select>
                        <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm mr-2" placeholder="E-mail keresése">
                        <button class="btn btn-sm btn-default"><i class="fas fa-search"></i></button>
                        <a href="{{ route('admin.subscriber.export') }}" class="btn btn-sm btn-outline-success ml-auto">
                            <i class="fas fa-file-csv"></i> CSV export
                        </a>
                    </form>
                </div>

                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-sm mb-0">
                        <thead>
                            <tr>
                                <th>E-mail</th>
                                <th>Értesítés</th>
                                <th>Szűrők</th>
                                <th class="text-center">Figyelt</th>
                                <th>Forrás</th>
                                <th>Feliratkozás</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subscribers as $subscriber)
                                <tr class="{{ $subscriber->isActive() ? '' : 'text-muted' }}">
                                    <td>{{ $subscriber->email }}</td>
                                    <td>
                                        @if (!$subscriber->isActive())
                                            <span class="badge badge-secondary">Leiratkozott {{ $subscriber->unsubscribed_at->format('Y.m.d.') }}</span>
                                        @elseif ($subscriber->wants_new_motors)
                                            <span class="badge badge-info">Új motorok</span>
                                        @else
                                            <span class="badge badge-light">Csak árfigyelés</span>
                                        @endif
                                    </td>
                                    <td class="small">
                                        @if ($subscriber->hasFilters())
                                            {{ collect($subscriber->brand_ids)->map(fn ($id) => $brands[$id] ?? null)->filter()->implode(', ') }}
                                            {{ collect($subscriber->category_ids)->map(fn ($id) => $categories[$id] ?? null)->filter()->implode(', ') }}
                                            @if ($subscriber->max_price)
                                                max. {{ number_format($subscriber->max_price, 0, '.', ' ') }} Ft
                                            @endif
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $subscriber->watches_count ?: '—' }}</td>
                                    <td class="small">{{ $subscriber->source }}</td>
                                    <td class="small" title="IP: {{ $subscriber->consent_ip }}">{{ optional($subscriber->consent_at ?? $subscriber->created_at)->format('Y.m.d. H:i') }}</td>
                                    <td class="text-right">
                                        <form action="{{ route('admin.subscriber.destroy', $subscriber) }}" method="POST"
                                              onsubmit="return confirm('Véglegesen törli: {{ $subscriber->email }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-xs btn-outline-danger" title="Végleges törlés (GDPR)"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center text-muted p-4">Nincs feliratkozó.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($subscribers->hasPages())
                    <div class="card-footer">{{ $subscribers->links() }}</div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            {{-- отправлено за 30 дней --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title">Kiküldött értesítések (30 nap)</h3></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        @foreach (\App\Models\NewsletterLog::TYPE_LABELS as $type => $label)
                            <tr>
                                <td>{{ $label }}</td>
                                <td class="text-right"><strong>{{ $stats['sent_30_days'][$type] ?? 0 }}</strong></td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>

            {{-- самые отслеживаемые --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title">Legtöbbet figyelt motorok</h3></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        @forelse ($topWatched as $motor)
                            <tr>
                                <td><a href="{{ route('admin.motor.edit', $motor) }}">{{ $motor->name }}</a></td>
                                <td class="text-right text-nowrap"><i class="fas fa-bell text-warning"></i> {{ $motor->watches_count }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-muted text-center p-3">Még senki nem figyel árat.</td></tr>
                        @endforelse
                    </table>
                </div>
            </div>

            {{-- предпросмотр и тест --}}
            <div class="card">
                <div class="card-header"><h3 class="card-title">Levelek előnézete és teszt</h3></div>
                <div class="card-body">
                    <p class="mb-2">
                        <a href="{{ route('admin.subscriber.preview', 'new') }}" target="_blank">Új motor</a> &middot;
                        <a href="{{ route('admin.subscriber.preview', 'digest') }}" target="_blank">Több új motor</a> &middot;
                        <a href="{{ route('admin.subscriber.preview', 'price_drop') }}" target="_blank">Árcsökkenés</a> &middot;
                        <a href="{{ route('admin.subscriber.preview', 'sold') }}" target="_blank">Eladva</a>
                    </p>
                    <form action="{{ route('admin.subscriber.test') }}" method="POST">
                        @csrf
                        <div class="form-group mb-2">
                            <select name="type" class="form-control form-control-sm">
                                <option value="new">Új motor</option>
                                <option value="digest">Több új motor</option>
                                <option value="price_drop">Árcsökkenés</option>
                                <option value="sold">Eladva</option>
                            </select>
                        </div>
                        <div class="input-group input-group-sm">
                            <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
                            <div class="input-group-append">
                                <button class="btn btn-primary">Tesztlevél küldése</button>
                            </div>
                        </div>
                    </form>
                    <small class="text-muted d-block mt-2">
                        A tesztlevél a legutóbbi motorok adataival készül; a leiratkozás link benne nem működik.
                    </small>
                </div>
            </div>
        </div>
    </div>
@stop
