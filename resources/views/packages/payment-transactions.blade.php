@extends('layouts.main')

@section('title')
    {{ __('All Transactions') }}
@endsection

@section('page-title')
<div class="page-title">
    <div class="row">
        <div class="col-12">
            <h4>@yield('title')</h4>
            <p class="text-muted mb-0">
                {{ __('Complete subscription payment history and payment proof records.') }}
            </p>
        </div>
    </div>
</div>
@endsection

@section('content')
<section class="section">

    <div class="card">
        <div class="card-body">

            <div class="alert alert-light border mb-4">
                <strong>{{ __('All Transactions') }}</strong>
                <div class="small text-muted">
                    {{ __('Open any transaction to review its complete history and submitted payment proof.') }}
                </div>
            </div>

            <div class="table-responsive">
                <table
                    class="table table-borderless table-striped"
                    id="table_list"
                    data-toggle="table"
                    data-url="{{ route('package.payment-transactions.show') }}"
                    data-side-pagination="server"
                    data-pagination="true"
                    data-page-list="[5,10,20,50,100]"
                    data-search="true"
                    data-search-align="right"
                    data-show-columns="true"
                    data-show-refresh="true"
                    data-sort-name="id"
                    data-sort-order="desc"
                    data-unique-id="id"
                    data-mobile-responsive="true">

                    <thead>
                    <tr>
                        <th data-field="id" data-sortable="true">{{ __('ID') }}</th>
                        <th data-field="transaction_id">{{ __('Transaction ID') }}</th>
                        <th data-field="user_name">{{ __('User') }}</th>
                        <th data-field="package_name">{{ __('Package') }}</th>
                        <th data-field="amount">{{ __('Amount') }}</th>
                        <th data-field="payment_gateway">{{ __('Method') }}</th>
                        <th data-field="payment_status" data-formatter="paymentStatusFormatter">
                            {{ __('Status') }}
                        </th>
                        <th data-field="created_at">{{ __('Submitted') }}</th>
                        <th data-field="id" data-formatter="paymentDetailsButtonFormatter">
                            {{ __('Details') }}
                        </th>
                    </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>

    <div id="transactionDetailsModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">{{ __('Transaction Details') }}</h5>
                        <div class="small text-muted" id="historyTransactionId">—</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="text-muted small mb-2">{{ __('Customer') }}</div>
                                <div class="fw-bold mb-2" id="historyUser">—</div>

                                <div class="small mb-1">
                                    <strong>{{ __('Email') }}:</strong>
                                    <span id="historyEmail">—</span>
                                </div>

                                <div class="small">
                                    <strong>{{ __('Mobile') }}:</strong>
                                    <span id="historyMobile">—</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="text-muted small mb-2">{{ __('Package') }}</div>
                                <div class="fw-bold mb-2" id="historyPackage">—</div>

                                <div class="small mb-1">
                                    <strong>{{ __('Amount') }}:</strong>
                                    <span id="historyAmount">—</span>
                                </div>

                                <div class="small">
                                    <strong>{{ __('Status') }}:</strong>
                                    <span id="historyStatus">—</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="border rounded p-3 h-100">
                                <div class="text-muted small">{{ __('Payment Method') }}</div>
                                <div class="fw-semibold mt-1" id="historyGateway">—</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="border rounded p-3 h-100">
                                <div class="text-muted small">{{ __('Submitted') }}</div>
                                <div class="fw-semibold mt-1" id="historySubmitted">—</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="border rounded p-3 h-100">
                                <div class="text-muted small">{{ __('Last Updated') }}</div>
                                <div class="fw-semibold mt-1" id="historyUpdated">—</div>
                            </div>
                        </div>

                    </div>

                    <div class="border rounded p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="fw-bold">{{ __('Payment Proof') }}</div>
                                <div class="small text-muted">
                                    {{ __('Receipt submitted with this transaction.') }}
                                </div>
                            </div>

                            <a
                                id="historyProofOpen"
                                href="#"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-primary d-none">
                                {{ __('Open Full Size') }}
                            </a>
                        </div>

                        <div id="historyNoProof" class="alert alert-secondary mb-0 d-none">
                            {{ __('No payment proof is attached to this transaction.') }}
                        </div>

                        <div id="historyProofWrapper" class="text-center d-none">
                            <img
                                id="historyProofImage"
                                src=""
                                alt="Payment proof"
                                class="img-fluid rounded border"
                                style="max-height: 520px; object-fit: contain;">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</section>
@endsection

@section('script')
<script>
function escapeHtml(value) {
    return $('<div>').text(value ?? '—').html();
}

function paymentStatusFormatter(value) {
    const status = String(value || '').toLowerCase();

    let badge = 'secondary';

    if (status === 'succeed' || status === 'approved') {
        badge = 'success';
    } else if (status === 'rejected') {
        badge = 'danger';
    } else if (status === 'under review') {
        badge = 'warning';
    } else if (status === 'pending') {
        badge = 'info';
    }

    const label = status
        ? status.replace(/\b\w/g, (c) => c.toUpperCase())
        : 'Unknown';

    return `<span class="badge bg-${badge}">${escapeHtml(label)}</span>`;
}

function paymentDetailsButtonFormatter(value) {
    return `
        <button
            type="button"
            class="btn btn-sm btn-outline-primary"
            onclick="openTransactionDetails(${Number(value)})">
            View Details
        </button>
    `;
}

function openTransactionDetails(id) {
    const rows = $('#table_list').bootstrapTable('getData');
    const row = rows.find((item) => Number(item.id) === Number(id));

    if (!row) {
        return;
    }

    $('#historyTransactionId').text(row.transaction_id || `TXN-${row.id}`);
    $('#historyUser').text(row.user_name || '—');
    $('#historyEmail').text(row.user_email || '—');
    $('#historyMobile').text(row.user_mobile || '—');
    $('#historyPackage').text(row.package_name || '—');
    $('#historyAmount').text(row.amount ?? '—');
    $('#historyGateway').text(row.payment_gateway || '—');
    $('#historySubmitted').text(row.created_at || '—');
    $('#historyUpdated').text(row.updated_at || '—');
    $('#historyStatus').html(paymentStatusFormatter(row.payment_status));

    const proof = row.payment_receipt || '';

    if (proof) {
        $('#historyProofImage').attr('src', proof);
        $('#historyProofOpen').attr('href', proof).removeClass('d-none');
        $('#historyProofWrapper').removeClass('d-none');
        $('#historyNoProof').addClass('d-none');
    } else {
        $('#historyProofImage').attr('src', '');
        $('#historyProofOpen').attr('href', '#').addClass('d-none');
        $('#historyProofWrapper').addClass('d-none');
        $('#historyNoProof').removeClass('d-none');
    }

    bootstrap.Modal
        .getOrCreateInstance(document.getElementById('transactionDetailsModal'))
        .show();
}
</script>
@endsection
