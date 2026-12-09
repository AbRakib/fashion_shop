@extends('admin.layout')

@section('css')
<style>
    .coa-page {
        color: #1f2937;
    }

    .coa-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .coa-page-title {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
    }

    .coa-page-subtitle {
        color: #6b7280;
        font-size: 13px;
        margin-top: 4px;
    }

    .coa-card {
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        box-shadow: none;
    }

    .coa-card .card-header {
        padding: 12px 16px;
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
    }

    .coa-group-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
    }

    .coa-group-meta {
        color: #6b7280;
        font-size: 12px;
        margin-top: 2px;
    }

    .coa-badge {
        color: #374151;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        font-size: 12px;
        font-weight: 700;
    }

    .coa-table {
        margin-bottom: 0;
    }

    .coa-table thead th {
        color: #6b7280;
        background: #f9fafb;
        border-color: #e5e7eb;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .coa-table tbody td {
        border-color: #eef2f7;
        vertical-align: middle;
    }

    .coa-table th,
    .coa-table td {
        padding: 11px 16px;
    }

    .coa-account-name {
        color: #111827;
        font-weight: 600;
    }

    .coa-account-description {
        color: #6b7280;
        font-size: 12px;
        margin-top: 2px;
    }

    .coa-account-no,
    .coa-amount {
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .coa-amount {
        color: #111827;
        font-weight: 700;
    }

    .coa-empty {
        color: #9ca3af;
        padding: 18px 16px;
        text-align: center;
    }

    @media (max-width: 575.98px) {
        .coa-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .coa-table th,
        .coa-table td {
            padding: 10px 12px;
        }
    }
</style>
@endsection

@section('content')
    <div class="coa-page">
        <div class="coa-page-header">
            <div>
                <h4 class="coa-page-title">Chart of Accounts</h4>
                <div class="coa-page-subtitle">Grouped account list with current available balances.</div>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccountModal">
                <i class="fa fa-plus me-1"></i> Add Account
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('failed'))
            <div class="alert alert-danger">{{ session('failed') }}</div>
        @endif

        @foreach($typeLabels as $type => $label)
            @php($accounts = $groupedAccounts[$type] ?? collect())
            @php($groupBalance = $accounts->sum('available_balance'))

            <div class="card coa-card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="coa-group-title">{{ $label }}</h5>
                        <div class="coa-group-meta">{{ number_format($groupBalance, 2) }} total balance</div>
                    </div>
                    <span class="badge coa-badge">{{ $accounts->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @if($accounts->isEmpty())
                        <div class="coa-empty">No accounts found.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover coa-table">
                                <thead>
                                    <tr>
                                        <th>Account Name</th>
                                        <th>Account No</th>
                                        <th class="text-end">Available Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($accounts as $account)
                                        <tr>
                                            <td>
                                                <div class="coa-account-name">{{ $account->name }}</div>
                                                @if($account->description)
                                                    <div class="coa-account-description">{{ $account->description }}</div>
                                                @endif
                                            </td>
                                            <td class="coa-account-no">{{ $account->account_no ?? '-' }}</td>
                                            <td class="text-end coa-amount">{{ number_format($account->available_balance, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="modal fade" id="addAccountModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('backend.accounting.chart_of_accounts.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add Account</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-control" name="type" required>
                                <option value="{{ \App\Models\Accounting\Account::TYPE_CASH_BANK }}">Cash/Bank</option>
                                <option value="{{ \App\Models\Accounting\Account::TYPE_EXPENSE }}">Expense</option>
                                <option value="{{ \App\Models\Accounting\Account::TYPE_INCOME }}">Income</option>
                                <option value="{{ \App\Models\Accounting\Account::TYPE_OWNER_EQUITY }}">Owner Equity</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account No (Optional)</label>
                            <input type="text" name="account_no" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Opening Balance</label>
                            <input type="number" name="opening_balance" class="form-control" step="0.01" min="0" value="0">
                        </div>
                        <div>
                            <label class="form-label">Description (Optional)</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
