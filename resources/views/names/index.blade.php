@extends('layouts.app')

@section('title', 'Nevek listája')

@section('content')
    <h1 class="h3 mb-3">Magyar keresztnevek</h1>

    {{-- Kereső --}}
    <form method="GET" action="{{ route('names.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                   placeholder="Keresés névre, pl. Anna">
        </div>
        <div class="col-md-3">
            <select name="searchIn" class="form-select">
                <option value="name" @selected(request('searchIn', 'name') === 'name')>Csak a névben</option>
                <option value="all" @selected(request('searchIn') === 'all')>Névben és leírásban</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-success">Keresés</button>
            @if ($search)
                <a href="{{ route('names.index') }}" class="btn btn-outline-secondary">Törlés</a>
            @endif
        </div>
    </form>

    {{-- Találatok --}}
    @forelse ($names as $item)
        @php
            $sexLabel = match ($item['sex'] ?? null) {
                1 => 'Férfinév',
                2 => 'Női név',
                3 => 'Uniszex',
                default => '',
            };
        @endphp

        <div class="card name-card mb-2">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h2 class="h5 mb-1">
                            <a href="{{ route('names.show', $item['name']) }}" class="text-decoration-none">
                                {{ $item['name'] }}
                            </a>
                        </h2>
                        @if ($sexLabel)
                            <span class="badge text-bg-secondary">{{ $sexLabel }}</span>
                        @endif
                    </div>
                    <a href="{{ route('names.show', $item['name']) }}" class="btn btn-sm btn-outline-success">
                        Részletek
                    </a>
                </div>

                @if (!empty($item['description']))
                    <p class="mt-2 mb-0 text-muted description">
                        {{ \Illuminate\Support\Str::limit($item['description'], 220) }}
                    </p>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            Nincs találat. Próbálj rövidebb keresőszót, vagy keress a leírásban is.
        </div>
    @endforelse

    {{-- Lapozás: az API csak a következő oldal tokenjét adja --}}
    <div class="d-flex justify-content-between mt-4">
        <div>
            @if (request('pageToken'))
                <a href="{{ route('names.index', array_filter(['search' => $search, 'searchIn' => request('searchIn')])) }}"
                   class="btn btn-outline-secondary">Első oldal</a>
            @endif
        </div>
        <div>
            @if ($nextToken)
                <a href="{{ route('names.index', array_filter([
                        'search'    => $search,
                        'searchIn'  => request('searchIn'),
                        'pageToken' => $nextToken,
                    ])) }}"
                   class="btn btn-success">Következő oldal</a>
            @endif
        </div>
    </div>
@endsection
