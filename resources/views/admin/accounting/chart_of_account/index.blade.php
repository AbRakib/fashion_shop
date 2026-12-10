@extends('admin.layout')

@section('css_plugins')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
@endsection

@section('css')
<style>
    .coa-page { color:#101016; }
    .coa-intro { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:16px; }
    .coa-intro h2, .coa-group-title { margin:0; color:#101016; font-size:18px; font-weight:700; letter-spacing:-.5px; }
    .coa-intro p, .coa-group-meta { margin:6px 0 0; color:#888696; font-size:13px; }
    .coa-card { margin-bottom:16px; padding:0; overflow:hidden; }
    .coa-card-header { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:20px 24px; border-bottom:1px solid #eeeef2; }
    .coa-group-title { font-size:16px; }
    .coa-badge { padding:6px 10px; border-radius:8px; background:#f1e7ff; color:#8441df; font-size:12px; font-weight:700; }
    .coa-table { margin:0; }
    .coa-table th, .coa-table td { padding:15px 24px; vertical-align:middle; }
    .coa-table th { color:#92909d; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.5px; }
    .coa-table td { color:#555260; }
    .coa-account-name { color:#101016; font-weight:600; }
    .coa-account-description { color:#92909d; font-size:12px; margin-top:3px; white-space:normal; }
    .coa-account-no, .coa-amount { font-variant-numeric:tabular-nums; white-space:nowrap; }
    .coa-table .coa-amount { color:#17151d; font-weight:700; }
    .coa-empty { padding:30px 24px; text-align:center; color:#92909d; font-size:13px; }
    .coa-type-select { appearance:none; cursor:pointer; padding-right:42px; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%238441df' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 14px center; }
    .coa-type-select option { color:#33303c; background:#fff; }
    .coa-field { position:relative; margin-bottom:20px; }
    .coa-field:last-child { margin-bottom:0; }
    .coa-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
    .coa-field label i { margin-right:5px; color:#8998aa; }
    .cash-in-modal .coa-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background-color:#fff; color:#263449; box-shadow:none; }
    .cash-in-modal .coa-field .form-control::placeholder { color:#8998aa; opacity:1; }
    .cash-in-modal .coa-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
    .cash-in-modal .coa-field textarea.form-control { min-height:88px; resize:vertical; }
    .cash-in-modal .coa-field .coa-type-select { padding-right:42px; }
    .coa-field .select2-container { width:100% !important; }
    #addAccountModal .select2-container { font-size:13px; }
    .coa-field .select2-container--default .select2-selection--single { height:44px; border:1px solid #c7d1dd; border-radius:8px; }
    .coa-field .select2-container--default .select2-selection--single .select2-selection__rendered { padding:0 36px 0 12px; color:#263449; line-height:42px; }
    .coa-field .select2-container--default .select2-selection--single .select2-selection__arrow { height:42px; right:12px; }
    .coa-field .select2-container--default .select2-selection--single .select2-selection__arrow b { border-color:#8441df transparent transparent; }
    .coa-field .select2-container--open .select2-selection--single, .coa-field .select2-container--focus .select2-selection--single { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
    #addAccountModal .select2-dropdown { border:1px solid #c7d1dd; border-radius:8px; overflow:hidden; box-shadow:0 6px 18px rgba(38,52,73,.12); }
    #addAccountModal .select2-search--dropdown { padding:6px; }
    #addAccountModal .select2-search__field { padding:5px 8px; font:inherit; border:1px solid #c7d1dd; border-radius:4px; }
    #addAccountModal .select2-results__option { padding:6px 12px; color:#263449; line-height:1.5; }
    #addAccountModal .select2-results__option--highlighted[aria-selected] { background:#f1e7ff; color:#263449; }
    #addAccountModal .select2-results__option[aria-selected=true] { background:#f7f2ff; }
    @media (max-width:575.98px) { .coa-intro { align-items:flex-start; flex-direction:column; } .coa-card-header { padding:16px; } .coa-table th, .coa-table td { padding:12px 16px; } }
</style>
@endsection

@section('js_plugins')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection

@section('js')
<script>
    $(function () {
        $('#accountType').select2({
            dropdownParent: $('#addAccountModal'),
            minimumResultsForSearch: 0,
            width: '100%'
        });
    });
</script>
@endsection

@section('content')
    <div class="coa-page">
        <div class="fashion-card coa-intro">
            <div>
                <h2>Chart of Accounts</h2>
                <p>View your accounts and available balances.</p>
            </div>
            <button class="cash-in-primary" type="button" data-bs-toggle="modal" data-bs-target="#addAccountModal">
                <i class="fa fa-plus" aria-hidden="true"></i> Add Account
            </button>
        </div>

        @foreach($typeLabels as $type => $label)
            @php($accounts = $groupedAccounts[$type] ?? collect())
            @php($groupBalance = $accounts->sum('available_balance'))

            <div class="fashion-card coa-card">
                <div class="coa-card-header">
                    <div>
                        <h5 class="coa-group-title">{{ $label }}</h5>
                        <div class="coa-group-meta">{{ number_format($groupBalance, 2) }} total balance</div>
                    </div>
                    <span class="coa-badge">{{ $accounts->count() }}</span>
                </div>
                <div class="card-body p-0">
                    @if($accounts->isEmpty())
                        <div class="coa-empty">No accounts found.</div>
                    @else
                        <div class="table-responsive">
                            <table class="fashion-table coa-table">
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
            <div class="modal-content cash-in-modal">
                <form method="POST" action="{{ route('backend.accounting.chart_of_accounts.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add Account</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="coa-field">
                            <label for="accountType"><i class="fa fa-list" aria-hidden="true"></i>Type</label>
                            <select id="accountType" class="form-control coa-type-select" name="type" required>
                                <option value="{{ \App\Models\Accounting\Account::TYPE_CASH_BANK }}">Cash/Bank</option>
                                <option value="{{ \App\Models\Accounting\Account::TYPE_EXPENSE }}">Expense</option>
                                <option value="{{ \App\Models\Accounting\Account::TYPE_INCOME }}">Income</option>
                                <option value="{{ \App\Models\Accounting\Account::TYPE_OWNER_EQUITY }}">Owner Equity</option>
                            </select>
                        </div>
                        <div class="coa-field">
                            <label for="accountName"><i class="fa fa-user" aria-hidden="true"></i>Name</label>
                            <input id="accountName" type="text" name="name" class="form-control" placeholder="Account name" required>
                        </div>
                        <div class="coa-field">
                            <label for="accountNumber"><i class="fa fa-hashtag" aria-hidden="true"></i>Account No (Optional)</label>
                            <input id="accountNumber" type="text" name="account_no" class="form-control" placeholder="Account number">
                        </div>
                        <div class="coa-field">
                            <label for="openingBalance"><i class="fa fa-money" aria-hidden="true"></i>Opening Balance</label>
                            <input id="openingBalance" type="number" name="opening_balance" class="form-control" step="0.01" min="0" value="0">
                        </div>
                        <div class="coa-field">
                            <label for="accountDescription"><i class="fa fa-file-text-o" aria-hidden="true"></i>Description (Optional)</label>
                            <textarea id="accountDescription" name="description" class="form-control" rows="3" placeholder="Add a description"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="cash-in-primary" type="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
