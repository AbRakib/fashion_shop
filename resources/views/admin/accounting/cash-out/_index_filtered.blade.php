<div class="table-responsive">
    <table class="fashion-table cash-in-table">
        <thead>
            <tr>
                <th>Trx No</th>
                <th>Date</th>
                <th>Cash Account</th>
                <th>Account Name</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($entries as $item)
                <tr>
                    <td><span class="cash-in-transaction">{{ $item->transaction_no }}</span></td>
                    <td>{{ $item->date }}</td>
                    <td>{{ $accountNames[$item->account_id] ?? '-' }}</td>
                    <td>{{ $counterpartAccountNames[$item->batch_no] ?? '-' }}</td>
                    <td class="text-end cash-in-amount">{{ number_format($item->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="cash-in-empty"><i class="fa-solid fa-receipt" aria-hidden="true"></i><strong>No cash out entries found</strong><span>Outgoing transactions will appear here.</span></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="cash-in-pagination">
    {{ $entries->appends(request()->query())->links() }}
</div>
