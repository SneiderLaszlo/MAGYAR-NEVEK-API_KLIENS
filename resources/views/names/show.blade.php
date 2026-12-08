@extends('layouts.app')

@section('title', $name['name'] ?? 'Név részletei')

@section('content')
    @php
        $sexLabel = match ($name['sex'] ?? null) {
            1 => 'Férfinév',
            2 => 'Női név',
            3 => 'Uniszex',
            default => '',
        };
        $sortedStats = collect($stats)->sortByDesc('year')->values();
        $maxFirst = max(1, (int) $sortedStats->max('first'));
    @endphp

    <a href="{{ url()->previous() }}" class="btn btn-sm btn-outline-secondary mb-3">Vissza a listához</a>

    <div class="card mb-4">
        <div class="card-body">
            <h1 class="h3">{{ $name['name'] }}</h1>
            <p class="mb-2">
                @if ($sexLabel)
                    <span class="badge text-bg-secondary">{{ $sexLabel }}</span>
                @endif
                @if (isset($name['certificate']))
                    <span class="badge {{ $name['certificate'] ? 'text-bg-success' : 'text-bg-warning' }}">
                        {{ $name['certificate'] ? 'Anyakönyvezhető' : 'Nem anyakönyvezhető' }}
                    </span>
                @endif
                @if (!empty($name['phonetic']))
                    <span class="text-muted ms-2">Kiejtés: {{ $name['phonetic'] }}</span>
                @endif
            </p>

            <h2 class="h5 mt-4">Leírás</h2>
            @if (!empty($name['description']))
                <p class="description">{{ $name['description'] }}</p>
            @else
                <p class="text-muted">Ehhez a névhez nincs leírás.</p>
            @endif

            @if (!empty($name['descriptionEnglish']))
                <h2 class="h6 text-muted">Angol leírás</h2>
                <p class="description text-muted">{{ $name['descriptionEnglish'] }}</p>
            @endif
        </div>
    </div>

    <div class="row g-4">
        {{-- Névnapok --}}
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Névnapok</h2>
                    @forelse ($nameDays as $day)
                        <div class="d-flex justify-content-between border-bottom py-1">
                            <span>{{ $day['hu'] }}</span>
                            @if (!empty($day['main']))
                                <span class="badge text-bg-success">fő névnap</span>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">Nincs névnap-adat.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Statisztika --}}
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Statisztika</h2>
                    @if ($sortedStats->isEmpty())
                        <p class="text-muted mb-0">Nincs statisztikai adat ehhez a névhez.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead>
                                    <tr>
                                        <th>Év</th>
                                        <th class="text-end">Első név</th>
                                        <th class="text-end">Második név</th>
                                        <th style="width:35%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sortedStats as $row)
                                        <tr>
                                            <td>{{ $row['year'] }}</td>
                                            <td class="text-end">{{ number_format($row['first'], 0, ',', ' ') }}</td>
                                            <td class="text-end">{{ number_format($row['middle'], 0, ',', ' ') }}</td>
                                            <td>
                                                <div class="progress" role="progressbar" aria-label="Első névként adott darabszám">
                                                    <div class="progress-bar bg-success"
                                                         style="width: {{ round($row['first'] / $maxFirst * 100) }}%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
