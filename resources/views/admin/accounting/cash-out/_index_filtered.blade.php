<div class="table-responsive">
    <table class="table table-bordered table-hover mb-0">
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
                    <td>{{ $item->transaction_no }}</td>
                    <td>{{ $item->date }}</td>
                    <td>{{ $accountNames[$item->account_id] ?? '-' }}</td>
                    <td>{{ $counterpartAccountNames[$item->batch_no] ?? '-' }}</td>
                    <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">No cash out entries found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-2">
    {{ $entries->appends(request()->query())->links() }}
</div>
