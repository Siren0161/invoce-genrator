@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-kicker">{{ $invoice->exists ? 'Update billing' : 'New billing' }}</div>
            <h1 class="page-title">{{ $invoice->exists ? 'Edit Invoice' : 'Create Invoice' }}</h1>
            <p class="page-subtitle">Choose the client, add services, and let the totals update automatically.</p>
        </div>
    </div>

    <form method="POST" action="{{ $action }}" id="invoice-form">
        @csrf
        @if($method === 'PUT') @method('PUT') @endif

        <div class="section-card p-3 p-lg-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Invoice Date</label>
                    <input type="date" class="form-control" name="invoice_date" value="{{ old('invoice_date', optional($invoice->invoice_date)->format('Y-m-d') ?? now()->toDateString()) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Template</label>
                    <select name="template_id" id="template_id" class="form-select" required>
                        <option value="">Select template</option>
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}" @selected(old('template_id', $invoice->template_id) == $template->id)>{{ $template->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Existing Client</label>
                    <select name="client_id" id="client_id" class="form-select">
                        <option value="">Add New Client</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" data-gst="{{ $client->gst_number }}" @selected(old('client_id', $invoice->client_id) == $client->id)>{{ $client->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bill Type</label>
                    @php($billType = old('bill_type', $invoice->bill_type ?? 'gst'))
                    <select class="form-select" name="bill_type" id="bill_type" required>
                        <option value="gst" @selected($billType === 'gst')>GST Tax Invoice</option>
                        <option value="non_gst" @selected($billType === 'non_gst')>Non-GST Receipt</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card mt-3" id="new-client-card">
            <div class="card-header">New Client</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" name="new_client_name" value="{{ old('new_client_name') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">GST Number (Optional)</label>
                    <input type="text" class="form-control" name="new_client_gst" value="{{ old('new_client_gst') }}">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" rows="2" name="new_client_address">{{ old('new_client_address') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Invoice Items</span>
                <button class="btn btn-sm btn-primary" type="button" id="add-row">Add Row</button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle" id="items-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th class="text-center" style="width: 100px;">Qty</th>
                            <th class="text-end" style="width: 130px;">Rate</th>
                            <th class="text-end" style="width: 140px;">Amount</th>
                            <th class="text-end" style="width: 92px;"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="row g-3 mt-1">
            <div class="col-md-4"><label class="form-label">Subtotal</label><input class="form-control amount-input" id="subtotal" readonly></div>
            <div class="col-md-4"><label class="form-label" id="gst_label">GST (18%)</label><input class="form-control amount-input" id="gst_amount" readonly></div>
            <div class="col-md-4"><label class="form-label">Final Amount</label><input class="form-control amount-input" id="final_amount" readonly></div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Payment</div>
            <div class="card-body row g-3">
                <div class="col-md-3">
                    <label class="form-label">Payment Status</label>
                    <select class="form-select" name="payment_status" id="payment_status" required>
                        @php($status = old('payment_status', $invoice->payment_status ?? 'unpaid'))
                        <option value="unpaid" @selected($status==='unpaid')>Unpaid</option>
                        <option value="partial" @selected($status==='partial')>Partial</option>
                        <option value="full" @selected($status==='full')>Full</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Amount Received</label>
                    <input type="number" step="0.01" min="0" class="form-control" name="amount_received" id="amount_received" value="{{ old('amount_received') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Payment Date</label>
                    <input type="date" class="form-control" name="payment_date" value="{{ old('payment_date', now()->toDateString()) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Method</label>
                    <input type="text" class="form-control" name="payment_method" value="{{ old('payment_method', 'Bank Transfer') }}">
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Template Preview</div>
            <div class="card-body">
                <iframe id="template-preview" class="w-100 rounded" style="height:260px;border:1px solid #e4e7ec;background:#fff;"></iframe>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-success px-4">Save Invoice</button>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        const services = @json($services->map(fn($s) => ['id' => $s->id, 'name' => $s->name, 'price' => (float)$s->price])->values());
        const existingItems = @json($existingItems);
        const tbody = document.querySelector('#items-table tbody');

        function serviceOptions(selected = '') {
            let html = '<option value="">Select Service</option>';
            services.forEach(s => {
                const picked = String(selected) === String(s.id) ? 'selected' : '';
                html += `<option value="${s.id}" ${picked}>${s.name}</option>`;
            });
            return html;
        }

        function addRow(serviceId = '', qty = 1) {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><select class="form-select service-select" required>${serviceOptions(serviceId)}</select></td>
                <td><input class="form-control qty-input" type="number" step="1" min="1" value="${qty}" required></td>
                <td><input class="form-control amount-input price-input" readonly></td>
                <td><input class="form-control amount-input total-input" readonly></td>
                <td class="text-end"><button type="button" class="btn btn-outline-danger btn-sm remove-row">Remove</button></td>
            `;
            tbody.appendChild(tr);
            bindRow(tr);
            reindexRows();
            recalc();
        }

        function reindexRows() {
            tbody.querySelectorAll('tr').forEach((tr, index) => {
                tr.querySelector('.service-select').name = `items[${index}][service_id]`;
                tr.querySelector('.qty-input').name = `items[${index}][quantity]`;
            });
        }

        function bindRow(tr) {
            tr.querySelector('.service-select').addEventListener('change', recalc);
            tr.querySelector('.qty-input').addEventListener('input', recalc);
            tr.querySelector('.remove-row').addEventListener('click', () => {
                tr.remove();
                reindexRows();
                recalc();
            });
        }

        function recalc() {
            let subtotal = 0;
            tbody.querySelectorAll('tr').forEach(tr => {
                const serviceId = tr.querySelector('.service-select').value;
                const qty = parseFloat(tr.querySelector('.qty-input').value || '0');
                const service = services.find(s => String(s.id) === String(serviceId));
                const price = service ? service.price : 0;
                const total = price * qty;
                tr.querySelector('.price-input').value = price.toFixed(2);
                tr.querySelector('.total-input').value = total.toFixed(2);
                subtotal += total;
            });
            const gst = subtotal * 0.18;
            const billType = document.getElementById('bill_type').value;
            const appliedGst = billType === 'gst' ? gst : 0;
            const final = subtotal + appliedGst;
            document.getElementById('subtotal').value = subtotal.toFixed(2);
            document.getElementById('gst_amount').value = appliedGst.toFixed(2);
            document.getElementById('final_amount').value = final.toFixed(2);
            document.getElementById('gst_label').textContent = billType === 'gst' ? 'GST (18%)' : 'GST (Not Applicable)';

            const paymentStatus = document.getElementById('payment_status').value;
            const amountInput = document.getElementById('amount_received');
            amountInput.disabled = paymentStatus !== 'partial';
            if (paymentStatus === 'full') amountInput.value = final.toFixed(2);
            if (paymentStatus === 'unpaid') amountInput.value = '';
        }

        document.getElementById('add-row').addEventListener('click', () => addRow('', 1));
        document.getElementById('payment_status').addEventListener('change', recalc);
        document.getElementById('bill_type').addEventListener('change', recalc);

        function toggleClientCard() {
            document.getElementById('new-client-card').style.display = document.getElementById('client_id').value ? 'none' : 'block';
        }
        document.getElementById('client_id').addEventListener('change', toggleClientCard);

        async function loadPreview() {
            const id = document.getElementById('template_id').value;
            if (!id) return;
            const response = await fetch(`/templates/${id}/preview`);
            const data = await response.json();
            document.getElementById('template-preview').srcdoc = data.html;
        }
        document.getElementById('template_id').addEventListener('change', loadPreview);

        existingItems.forEach(item => addRow(item.service_id || '', item.quantity || 1));
        if (existingItems.length === 0) addRow('', 1);
        toggleClientCard();
        loadPreview();
        recalc();
    </script>
@endsection
