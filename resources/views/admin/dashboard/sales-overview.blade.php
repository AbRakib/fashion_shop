            <div class="card-heading">
                <div><h2>Sales Overview</h2>
                    <div class="sales-total">{{ currencyInfo()['symbol'] }} {{ number_format($salesOverview['total'], 2) }}
                        @if ($salesOverview['change'] === null)
                            <small>No sales in {{ $salesOverview['comparison_label'] }}</small>
                        @else
                            <span class="{{ $salesOverview['change'] < 0 ? 'text-danger' : ($salesOverview['change'] == 0 ? 'text-muted' : '') }}">{{ $salesOverview['change'] > 0 ? '↑ +' : ($salesOverview['change'] < 0 ? '↓ ' : '') }}{{ number_format($salesOverview['change'], 1) }}%</span>
                            <small>vs. {{ $salesOverview['comparison_label'] }}</small>
                        @endif
                    </div>
                </div>
                <div class="dropdown sales-period-picker">
                    <button class="sales-period-toggle" type="button" id="sales-period-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                        <span>{{ $salesOverview['periods'][$salesOverview['period']] }}</span>
                        <i class="fa-solid fa-chevron-down sales-period-chevron" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end sales-period-menu" aria-labelledby="sales-period-toggle">
                        <li><h6 class="dropdown-header">Sales period</h6></li>
                        @foreach ($salesOverview['periods'] as $value => $label)
                            <li><a class="dropdown-item {{ $salesOverview['period'] === $value ? 'active' : '' }}" href="{{ route('backend.dashboard', ['sales_period' => $value]) }}" @if ($salesOverview['period'] === $value) aria-current="true" @endif>
                                <span>{{ $label }}</span>
                                @if ($salesOverview['period'] === $value)<i class="fa-solid fa-check" aria-hidden="true"></i>@endif
                            </a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <p class="text-muted small mt-2 mb-0">{{ $salesOverview['range_label'] }}</p>
            @php
                $salesPoints = collect($salesOverview['days'])->map(function ($day, $index) use ($salesOverview) {
                    return round(count($salesOverview['days']) === 1 ? 380 : $index * 760 / (count($salesOverview['days']) - 1), 2).','.round(190 - $day['total'] / $salesOverview['axis_max'] * 190, 2);
                })->implode(' ');
            @endphp
            <div class="sales-chart" role="img" aria-label="Daily sales for {{ $salesOverview['range_label'] }}: {{ currencyInfo()['symbol'] }} {{ number_format($salesOverview['total'], 2) }} total">
                <div class="chart-y">@for ($tick = 5; $tick >= 0; $tick--)<span>{{ number_format($salesOverview['axis_max'] * $tick / 5) }}</span>@endfor</div>
                <div class="chart-plot">
                    <svg viewBox="0 0 760 190" preserveAspectRatio="none" aria-hidden="true">
                        <defs><linearGradient id="salesFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#a16cf5" stop-opacity=".35"/><stop offset="1" stop-color="#a16cf5" stop-opacity=".05"/></linearGradient></defs>
                        <polygon points="0,190 {{ $salesPoints }} 760,190" fill="url(#salesFill)"/>
                        <polyline points="{{ $salesPoints }}" fill="none" stroke="#8b46fa" stroke-width="3" vector-effect="non-scaling-stroke"/>
                        @foreach ($salesOverview['days'] as $day)
                            <circle cx="{{ count($salesOverview['days']) === 1 ? 380 : $loop->index * 760 / (count($salesOverview['days']) - 1) }}" cy="{{ 190 - $day['total'] / $salesOverview['axis_max'] * 190 }}" r="4" fill="#8b46fa"><title>{{ $day['date'] }}: {{ currencyInfo()['symbol'] }} {{ number_format($day['total'], 2) }}</title></circle>
                        @endforeach
                    </svg>
                </div>
                <div class="chart-x">@foreach ($salesOverview['tick_indices'] as $index)<span>{{ $salesOverview['days'][$index]['label'] }}</span>@endforeach</div>
            </div>
