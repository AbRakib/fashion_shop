<div class="modal fade" id="cashOutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content cash-in-modal">
            <form id="cashOutStoreForm" action="{{ route('backend.accounting.cash_out.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Cash Out</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                        <div class="cash-out-field">
                            <label for="cashOutDate"><i class="fa fa-calendar" aria-hidden="true"></i>Date</label>
                            <input id="cashOutDate" type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="cash-out-field">
                            <label for="cashOutCashAccount"><i class="fa fa-bank" aria-hidden="true"></i>Cash/Bank</label>
                            <select id="cashOutCashAccount" class="form-control" name="cash_account_id" required>
                                <option value="">Select</option>
                                @foreach($cashAccounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->name }} ({{ number_format($acc->available_balance,2) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cash-out-field">
                            <label for="cashOutTargetAccount"><i class="fa fa-list" aria-hidden="true"></i>Expense/Drawings Account</label>
                            <select id="cashOutTargetAccount" class="form-control" name="target_account_id" required>
                                <option value="">Select</option>
                                @foreach($targetAccounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="cash-out-field">
                            <label for="cashOutAmount"><i class="fa fa-money" aria-hidden="true"></i>Amount</label>
                            <input id="cashOutAmount" type="number" class="form-control" name="amount" placeholder="Enter amount" step="0.01" min="0.01" required>
                        </div>
                        <div class="cash-out-field">
                            <label for="cashOutDescription"><i class="fa fa-file-text-o" aria-hidden="true"></i>Description</label>
                            <textarea id="cashOutDescription" class="form-control" name="description" rows="3" placeholder="Add a description"></textarea>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="cash-in-primary" type="submit">Save Cash Out</button>
                </div>
            </form>
        </div>
    </div>
</div>
