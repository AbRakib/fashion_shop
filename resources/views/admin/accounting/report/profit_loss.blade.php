@extends('admin.layout')

@section('css')
<style>
    .pl-page { color: #18233a; padding-bottom: 32px; }
    .pl-heading { margin-bottom: 24px; }
    .pl-eyebrow { color: #6d5ce7; font-size: 11px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .pl-heading h1 { color: #17213a; font-size: 28px; font-weight: 750; letter-spacing: -.035em; margin: 7px 0; }
    .pl-period { color: #7b8799; font-size: 14px; }
    .pl-period i { color: #8174e9; margin-right: 6px; }
    .pl-toolbar, .pl-card { border: 1px solid #e9ecf3; border-radius: 8px; box-shadow: none; }
    .pl-toolbar { background: #fff; margin-bottom: 16px !important; }
    .pl-toolbar .card-body { padding: 14px 16px; }
    .pl-toolbar .form-label { color: #637086; font-size: 12px; margin-bottom: 7px; }
    .pl-toolbar .form-control { border-color: #e2e7ef; border-radius: 8px; min-height: 36px; color: #334155; }
    .pl-toolbar .btn { border-radius: 8px; min-height: 36px; padding: 6px 14px; font-weight: 600; }
    .pl-toolbar .btn-primary { background: #6757d8; border-color: #6757d8; }
    .pl-toolbar .btn-primary:hover { background: #5545c4; border-color: #5545c4; }
    .pl-metric { position: relative; overflow: hidden; background: #fff; margin-bottom: 0; }
    .pl-metric .card-body { padding: 14px 16px !important; }
    .pl-metric::before { position: absolute; top: 0; left: 0; right: 0; height: 2px; content: ''; background: #7668e5; }
    .pl-metric.pl-muted::before { background: #f2aa55; }
    .pl-metric.pl-success::before { background: #32b995; }
    .pl-metric.pl-danger::before { background: #e56873; }
    .pl-metric-label { color: #718096; font-size: 12px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; }
    .pl-metric-value { color: #1b2941; font-size: 20px; font-weight: 650; letter-spacing: -.03em; line-height: 1.25; overflow-wrap: anywhere; }
    .pl-metric-note { color: #8a96a8; font-size: 11px; line-height: 1.4; }
    .pl-statement-card { overflow: hidden; }
    .pl-statement-card .card-header { border-bottom: 1px solid #edf0f5; padding: 22px 24px !important; }
    .pl-statement-card .card-header strong { color: #1b2941; font-size: 17px; }
    .pl-statement-card .badge { border-radius: 20px; font-size: 11px; padding: 7px 12px; }
    .pl-statement { border-collapse: separate; border-spacing: 0; }
    .pl-statement th, .pl-statement td { padding: 14px 24px; vertical-align: middle; border-color: #f0f2f6; }
    .pl-statement td { color: #526078; }
    .pl-section-row th { color: #7165cb; background: #f7f6fd !important; font-size: 11px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; padding-top: 11px; padding-bottom: 11px; }
    .pl-subtotal th { background: #fbfcfe; color: #26354d; font-size: 14px; }
    .pl-total th { background: #f3f1ff; border-top: 1px solid #e4dffa; color: #252d50; font-size: 16px; padding-top: 18px; padding-bottom: 18px; }
    .pl-amount { min-width: 170px; font-variant-numeric: tabular-nums; white-space: nowrap; }
    @media (max-width: 575.98px) {
        .pl-heading h1 { font-size: 24px; }
        .pl-metric-value { font-size: 20px; }
        .pl-statement th, .pl-statement td { padding-left: 16px; padding-right: 16px; }
        .pl-amount { min-width: 120px; }
    }
</style>
@endsection

@section('content')
<div class="pl-page">
    <div class="card pl-toolbar mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('backend.reports.profit_loss') }}" class="row g-3 align-items-end">
                <div class="col-lg-4 col-md-6">
                    <label for="pl-start-date" class="form-label fw-semibold">Start Date</label>
                    <input id="pl-start-date" type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-lg-4 col-md-6">
                    <label for="pl-end-date" class="form-label fw-semibold">End Date</label>
                    <input id="pl-end-date" type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-lg-4">
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="fa fa-filter me-1"></i> Filter
                        </button>
                        <a class="btn btn-light border" href="{{ route('backend.reports.profit_loss') }}">
                            <i class="fa fa-refresh me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card pl-card pl-metric h-100">
                <div class="card-body ps-4">
                    <div class="pl-metric-label mb-1">Net Sales</div>
                    <div class="pl-metric-value">{{ number_format($report['net_sales'], 2) }}</div>
                    <div class="pl-metric-note mt-1">
                        Sales {{ number_format($report['sales'], 2) }} less returns {{ number_format($report['sales_return'], 2) }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card pl-card pl-metric pl-muted h-100">
                <div class="card-body ps-4">
                    <div class="pl-metric-label mb-1">Net COGS</div>
                    <div class="pl-metric-value">{{ number_format($report['net_cogs'], 2) }}</div>
                    <div class="pl-metric-note mt-1">
                        COGS {{ number_format($report['cogs'], 2) }} less returns {{ number_format($report['sales_return_cogs'], 2) }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 mb-md-0">
            <div class="card pl-card pl-metric pl-success h-100">
                <div class="card-body ps-4">
                    <div class="pl-metric-label mb-1">Gross Profit</div>
                    <div class="pl-metric-value">{{ number_format($report['gross_profit'], 2) }}</div>
                    <div class="pl-metric-note mt-1">Before operating expenses</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card pl-card pl-metric {{ $report['net_profit'] < 0 ? 'pl-danger' : 'pl-success' }} h-100">
                <div class="card-body ps-4">
                    <div class="pl-metric-label mb-1">Net Profit</div>
                    <div class="pl-metric-value {{ $report['net_profit'] < 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($report['net_profit'], 2) }}
                    </div>
                    <div class="pl-metric-note mt-1">After total expenses</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card pl-card pl-statement-card">
        <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 py-3">
            <div>
                <strong>Profit and Loss Statement</strong>
                <div class="text-muted small">Amounts are calculated from accounting transactions in the selected period.</div>
            </div>
            <span class="badge {{ $report['net_profit'] < 0 ? 'bg-danger' : 'bg-success' }}">
                {{ $report['net_profit'] < 0 ? 'Loss' : 'Profit' }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table pl-statement mb-0">
                    <tbody>
                        <tr class="pl-section-row">
                            <th colspan="2" class="bg-light">Revenue</th>
                        </tr>
                        <tr>
                            <td>Sales</td>
                            <td class="text-end pl-amount">{{ number_format($report['sales'], 2) }}</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">Less: Sales Return</td>
                            <td class="text-end text-danger pl-amount">({{ number_format($report['sales_return'], 2) }})</td>
                        </tr>
                        <tr class="pl-subtotal">
                            <th>Net Sales</th>
                            <th class="text-end pl-amount">{{ number_format($report['net_sales'], 2) }}</th>
                        </tr>
                        <tr class="pl-section-row">
                            <th colspan="2" class="bg-light">Cost of Goods Sold</th>
                        </tr>
                        <tr>
                            <td>COGS</td>
                            <td class="text-end pl-amount">{{ number_format($report['cogs'], 2) }}</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">Less: Sales Return COGS</td>
                            <td class="text-end text-success pl-amount">({{ number_format($report['sales_return_cogs'], 2) }})</td>
                        </tr>
                        <tr class="pl-subtotal">
                            <th>Net COGS</th>
                            <th class="text-end pl-amount">{{ number_format($report['net_cogs'], 2) }}</th>
                        </tr>
                        <tr class="pl-subtotal">
                            <th>Gross Profit</th>
                            <th class="text-end pl-amount">{{ number_format($report['gross_profit'], 2) }}</th>
                        </tr>
                        <tr class="pl-section-row">
                            <th colspan="2" class="bg-light">Expenses</th>
                        </tr>
                        <tr>
                            <th>Total Expenses</th>
                            <td class="text-end pl-amount">{{ number_format($report['total_expenses'], 2) }}</td>
                        </tr>
                        @forelse($report['expense_breakdown'] as $expense)
                            <tr>
                                <td class="ps-4 text-muted">{{ $expense['account_name'] }}</td>
                                <td class="text-end text-muted pl-amount">{{ number_format($expense['amount'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="ps-4 text-muted">No expense transactions found.</td>
                                <td class="text-end text-muted pl-amount">0.00</td>
                            </tr>
                        @endforelse
                        <tr class="pl-total">
                            <th>Net Profit</th>
                            <th class="text-end pl-amount {{ $report['net_profit'] < 0 ? 'text-danger' : 'text-success' }}">
                                {{ number_format($report['net_profit'], 2) }}
                            </th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
