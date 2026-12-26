@use('App\Support\Money')

@forelse ($data as $row)
    <div class="bar-row">
        <div class="bar-head">
            <span class="bar-label">{{ $row['label'] }}</span>
            <span class="bar-value">
                R$ {{ Money::brl($row['total']) }}
                <small>{{ number_format($row['pct'], 1, ',', '.') }}%</small>
            </span>
        </div>
        <div class="bar-track" role="img"
             aria-label="{{ $row['label'] }}: {{ number_format($row['pct'], 1, ',', '.') }}% do total">
            <i style="width: {{ $row['pct'] }}%; background: {{ $row['color'] }}"></i>
        </div>
        <span class="rep-sub">{{ $row['count'] }} {{ $row['count'] === 1 ? 'lançamento' : 'lançamentos' }}</span>
    </div>
@empty
    <p class="muted">Ainda não há lançamentos neste orçamento.</p>
@endforelse