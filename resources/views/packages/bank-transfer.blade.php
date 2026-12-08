@extends('layouts.main')

@section('title')
    {{ __('Payment Requests') }}
@endsection

@section('page-title')
<div class="page-title">
    <div class="row">
        <div class="col-12">
            <h4>@yield('title')</h4>
            <p class="text-muted mb-0">
                {{ __('Pending subscription payment requests waiting for admin approval.') }}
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
                <strong>{{ __('Payment Requests') }}</strong>
                <div class="small text-muted">
                    {{ __('Open a request to review complete payment details and proof before approving or rejecting it.') }}
                </div>
            </div>

            <div class="table-responsive">
                <table
                    class="table table-borderless table-striped"
                    id="table_list"
                    data-toggle="table"
                    data-url="{{ route('package.bank-transfer.show') }}"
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
                        <th data-field="payment_status" data-formatter="paymentStatusFormatter">
                            {{ __('Status') }}
                        </th>
                        <th data-field="created_at">{{ __('Request Date') }}</th>
                        <th data-field="id" data-formatter="paymentDetailsButtonFormatter">
                            {{ __('Details') }}
                        </th>
                    </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>

    <div id="paymentDetailsModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title">{{ __('Payment Request Details') }}</h5>
                        <div class="small text-muted" id="detailTransactionId">—</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="text-muted small mb-2">{{ __('Customer') }}</div>

                                <div class="fw-bold mb-2" id="detailUser">—</div>

                                <div class="small mb-1">
                                    <strong>{{ __('Email') }}:</strong>
                                    <span id="detailEmail">—</span>
                                </div>

                                <div class="small">
                                    <strong>{{ __('Mobile') }}:</strong>
                                    <span id="detailMobile">—</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="text-muted small mb-2">{{ __('Subscription') }}</div>

                                <div class="fw-bold mb-2" id="detailPackage">—</div>

                                <div class="small mb-1">
                                    <strong>{{ __('Amount') }}:</strong>
                                    <span id="detailAmount">—</span>
                                </div>

                                <div class="small">
                                    <strong>{{ __('Status') }}:</strong>
                                    <span id="detailStatus">—</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <div class="text-muted small">{{ __('Payment Method') }}</div>
                                <div class="fw-semibold mt-1" id="detailGateway">—</div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <div class="text-muted small">{{ __('Submitted') }}</div>
                                <div class="fw-semibold mt-1" id="detailDate">—</div>
                            </div>
                        </div>

                    </div>

                    <div class="border rounded p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="fw-bold">{{ __('Payment Proof') }}</div>
                                <div class="small text-muted">
                                    {{ __('Verify the uploaded receipt before approving the package.') }}
                                </div>
                            </div>

                            <a
                                id="detailProofOpen"
                                href="#"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-primary d-none">
                                {{ __('Open Full Size') }}
                            </a>
                        </div>

                        <div
                            id="detailNoProof"
                            class="alert alert-warning mb-0 d-none">
                            {{ __('No payment proof was uploaded for this request.') }}
                        </div>

                        <div
                            id="detailProofWrapper"
                            class="text-center d-none">

                            <img
                                id="detailProofImage"
                                src=""
                                alt="Payment proof"
                                class="img-fluid rounded border"
                                style="max-height: 520px; object-fit: contain;">
                        </div>
                    </div>

                    <div class="border rounded p-3">
                        <div class="fw-bold mb-3">{{ __('Admin Decision') }}</div>

                        <form id="paymentDecisionForm" method="POST" action="">
                            @csrf
                            @method('PUT')

                            <label class="form-label">{{ __('Decision') }}</label>

                            <select
                                name="payment_status"
                                class="form-select"
                                required>

                                <option value="succeed">
                                    {{ __('Approve Payment & Activate Package') }}
                                </option>

                                <option value="rejected">
                                    {{ __('Reject Payment') }}
                                </option>
                            </select>

                            <div class="alert alert-warning mt-3">
                                {{ __('Approving this request activates the selected subscription package for the user.') }}
                            </div>

                            <button type="submit" class="btn btn-primary">
                                {{ __('Save Decision') }}
                            </button>
                        </form>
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

    if (status === 'under review') {
        badge = 'warning';
    } else if (status === 'pending') {
        badge = 'info';
    } else if (status === 'succeed' || status === 'approved') {
        badge = 'success';
    } else if (status === 'rejected') {
        badge = 'danger';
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
            class="btn btn-sm btn-primary"
            onclick="openPaymentDetails(${Number(value)})">
            View Details
        </button>
    `;
}

function openPaymentDetails(id) {
    const table = $('#table_list');
    const rows = table.bootstrapTable('getData');
    const row = rows.find((item) => Number(item.id) === Number(id));

    if (!row) {
        return;
    }

    $('#detailTransactionId').text(row.transaction_id || `TXN-${row.id}`);
    $('#detailUser').text(row.user_name || '—');
    $('#detailEmail').text(row.user_email || '—');
    $('#detailMobile').text(row.user_mobile || '—');
    $('#detailPackage').text(row.package_name || '—');
    $('#detailAmount').text(row.amount ?? '—');
    $('#detailGateway').text(row.payment_gateway || 'Bank Transfer');
    $('#detailDate').text(row.created_at || '—');

    const status = String(row.payment_status || 'pending');
    $('#detailStatus').html(paymentStatusFormatter(status));

    const proof = row.payment_receipt || '';

    if (proof) {
        $('#detailProofImage').attr('src', proof);
        $('#detailProofOpen').attr('href', proof).removeClass('d-none');
        $('#detailProofWrapper').removeClass('d-none');
        $('#detailNoProof').addClass('d-none');
    } else {
        $('#detailProofImage').attr('src', '');
        $('#detailProofOpen').attr('href', '#').addClass('d-none');
        $('#detailProofWrapper').addClass('d-none');
        $('#detailNoProof').removeClass('d-none');
    }

    const actionTemplate = @json(route('package.bank-transfer.update-status', '__ID__'));
    $('#paymentDecisionForm').attr(
        'action',
        actionTemplate.replace('__ID__', row.id)
    );

    bootstrap.Modal
        .getOrCreateInstance(document.getElementById('paymentDetailsModal'))
        .show();
}
</script>
@endsection
