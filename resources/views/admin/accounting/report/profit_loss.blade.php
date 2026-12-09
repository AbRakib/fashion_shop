@extends('admin.layout')

@section('css')
<style>
    .pl-page {
        color: #1f2937;
    }

    .pl-toolbar,
    .pl-card {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .pl-toolbar {
        background: #ffffff;
    }

    .pl-eyebrow {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .pl-period {
        color: #64748b;
        font-size: 14px;
    }

    .pl-metric {
        position: relative;
        overflow: hidden;
    }

    .pl-metric::before {
        position: absolute;
        inset: 0 auto 0 0;
        width: 4px;
        content: "";
        background: #0d6efd;
    }

    .pl-metric.pl-muted::before {
        background: #64748b;
    }

    .pl-metric.pl-success::before {
        background: #198754;
    }

    .pl-metric.pl-danger::before {
        background: #dc3545;
    }

    .pl-metric-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .pl-metric-value {
        color: #111827;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }

    .pl-metric-note {
        color: #94a3b8;
        font-size: 12px;
    }

    .pl-statement {
        border-collapse: separate;
        border-spacing: 0;
    }

    .pl-statement th,
    .pl-statement td {
        padding: 13px 18px;
        vertical-align: middle;
        border-color: #eef2f7;
    }

    .pl-section-row th {
        color: #334155;
        background: #f8fafc;
        font-size: 12px;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .pl-subtotal th,
    .pl-total th {
        background: #ffffff;
        font-size: 15px;
    }

    .pl-total th {
        border-top: 2px solid #cbd5e1;
        font-size: 17px;
    }

    .pl-amount {
        min-width: 170px;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    @media (max-width: 575.98px) {
        .pl-metric-value {
            font-size: 20px;
        }

        .pl-statement th,
        .pl-statement td {
            padding: 11px 12px;
        }

        .pl-amount {
            min-width: 130px;
        }
    }
</style>
@endsection

@section('content')
<div class="pl-page">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
        <div>
            {{-- <h4 class="mb-1">Profit and Loss</h4> --}}
            <div class="pl-period">
                {{ date('d M, Y', strtotime($startDate)) }} - {{ date('d M, Y', strtotime($endDate)) }}
            </div>
        </div>
    </div>

    <div class="card pl-toolbar mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('backend.reports.profit_loss') }}" class="row g-3 align-items-end">
                <div class="col-lg-4 col-md-6">
                    <label class="form-label fw-semibold">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-lg-4 col-md-6">
                    <label class="form-label fw-semibold">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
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
                    <div class="pl-metric-label mb-2">Net Sales</div>
                    <div class="pl-metric-value">{{ number_format($report['net_sales'], 2) }}</div>
                    <div class="pl-metric-note mt-2">
                        Sales {{ number_format($report['sales'], 2) }} less returns {{ number_format($report['sales_return'], 2) }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
            <div class="card pl-card pl-metric pl-muted h-100">
                <div class="card-body ps-4">
                    <div class="pl-metric-label mb-2">Net COGS</div>
                    <div class="pl-metric-value">{{ number_format($report['net_cogs'], 2) }}</div>
                    <div class="pl-metric-note mt-2">
                        COGS {{ number_format($report['cogs'], 2) }} less returns {{ number_format($report['sales_return_cogs'], 2) }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 mb-md-0">
            <div class="card pl-card pl-metric pl-success h-100">
                <div class="card-body ps-4">
                    <div class="pl-metric-label mb-2">Gross Profit</div>
                    <div class="pl-metric-value">{{ number_format($report['gross_profit'], 2) }}</div>
                    <div class="pl-metric-note mt-2">Before operating expenses</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card pl-card pl-metric {{ $report['net_profit'] < 0 ? 'pl-danger' : 'pl-success' }} h-100">
                <div class="card-body ps-4">
                    <div class="pl-metric-label mb-2">Net Profit</div>
                    <div class="pl-metric-value {{ $report['net_profit'] < 0 ? 'text-danger' : 'text-success' }}">
                        {{ number_format($report['net_profit'], 2) }}
                    </div>
                    <div class="pl-metric-note mt-2">After total expenses</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card pl-card">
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
