<div class="modal fade" id="cashInModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content cash-in-modal">
            <form id="cashInStoreForm" action="{{ route('backend.accounting.cash_in.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Cash In</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                        <div class="cash-in-field">
                            <label for="cashInDate"><i class="fa fa-calendar" aria-hidden="true"></i>Date</label>
                            <input id="cashInDate" type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="cash-in-field">
                            <label for="cashInCashAccount"><i class="fa fa-bank" aria-hidden="true"></i>Cash/Bank</label>
                            <select id="cashInCashAccount" class="form-control" name="cash_account_id" required>
                                <option value="">Select</option>
                                @foreach($cashAccounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->name }} ({{ number_format($acc->available_balance,2) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cash-in-field">
                            <label for="cashInSourceAccount"><i class="fa fa-list" aria-hidden="true"></i>Income/Investment Account</label>
                            <select id="cashInSourceAccount" class="form-control" name="source_account_id" required>
                                <option value="">Select</option>
                                @foreach($sourceAccounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cash-in-field">
                            <label for="cashInAmount"><i class="fa fa-money" aria-hidden="true"></i>Amount</label>
                            <input id="cashInAmount" type="number" class="form-control" name="amount" placeholder="Enter amount" step="0.01" min="0.01" required>
                        </div>
                        <div class="cash-in-field">
                            <label for="cashInDescription"><i class="fa fa-file-text-o" aria-hidden="true"></i>Description</label>
                            <textarea id="cashInDescription" class="form-control" name="description" rows="3" placeholder="Add a description"></textarea>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="cash-in-primary" type="submit">Save Cash In</button>
                </div>
            </form>
        </div>
    </div>
</div>
