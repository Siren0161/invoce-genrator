<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 14mm; }
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        .box { border: 1px solid #ddd; padding: 14px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #ddd; padding: 8px; word-wrap: break-word; }
        th { background: #f8f8f8; }
        .company-header {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 12px;
            padding: 12px 14px;
        }
        .company-header table {
            border-collapse: collapse;
            table-layout: fixed;
            width: 100%;
        }
        .company-header td {
            border: 0;
            padding: 0;
            vertical-align: top;
        }
        .company-logo-cell { width: 48%; }
        .company-logo {
            height: auto;
            max-height: 58px;
            max-width: 220px;
        }
        .company-bank-cell {
            color: #111827;
            font-size: 11px;
            line-height: 1.45;
            text-align: right;
            width: 52%;
        }
        .bank-title {
            color: #111827;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 3px;
            text-transform: uppercase;
        }
        .terms-box {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-top: 12px;
            padding: 12px 14px;
        }
        .terms-title {
            color: #111827;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
            text-transform: uppercase;
        }
        .terms-box ol {
            margin: 0;
            padding-left: 18px;
        }
        .terms-box li {
            line-height: 1.45;
            margin-bottom: 3px;
        }
        .breakdown-table thead th {
            background: #4338ca;
            color: #ffffff;
            font-weight: 700;
            border: 1px solid #3730a3;
            padding: 10px 8px;
        }
        .breakdown-table tbody tr:nth-child(odd) { background: #ffffff; }
        .breakdown-table tbody tr:nth-child(even) { background: #eef2ff; }
        .breakdown-table tbody td { border-color: #c7d2fe; }
        .pdf-footer {
            border-top: 1px dashed #cbd5e1;
            color: #6b7280;
            font-size: 11px;
            margin-top: 16px;
            padding-top: 10px;
        }
        .pdf-footer td { border: 0; padding: 0; }
    </style>
</head>
<body>
{!! $companyHeader !!}

{!! $renderedTemplate !!}

@if($invoice->bill_type === 'non_gst')
    <div class="box" style="background:#f0f9ff; border:1px solid #bae6fd; margin-top:10px;">
        <strong>Document Type:</strong> PAYMENT RECEIPT (NON-GST)
    </div>
@endif

<div class="box">
    <h3>Service Breakdown</h3>
    <table class="breakdown-table">
        <thead>
            <tr>
                <th style="text-align:left;">Service</th>
                <th style="text-align:center; width: 56px;">Qty</th>
                <th style="text-align:right;">Rate</th>
                <th style="text-align:right;">Amount</th>
            </tr>
        </thead>
        <tbody>
        @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item->service->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rs {{ number_format((float)$item->price, 2) }}</td>
                <td>Rs {{ number_format((float)$item->total, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <p><strong>Subtotal:</strong> Rs {{ number_format((float)$invoice->total_amount, 2) }}</p>
    <p><strong>{{ $invoice->bill_type === 'gst' ? 'GST (18%)' : 'GST (Not Applicable)' }}:</strong> Rs {{ number_format((float)$invoice->gst_amount, 2) }}</p>
    <p><strong>Final Amount:</strong> Rs {{ number_format((float)$invoice->final_amount, 2) }}</p>
    <p><strong>Paid:</strong> Rs {{ number_format((float)$invoice->paid_amount, 2) }} | <strong>Due:</strong> Rs {{ number_format((float)$invoice->due_amount, 2) }}</p>
</div>

{!! $termsHtml !!}

<div class="pdf-footer">
    <table>
        <tr>
            <td>Generated on {{ now()->format('d M Y, h:i A') }}</td>
            <td style="text-align: right;">Thank you for your business.</td>
        </tr>
    </table>
</div>
</body>
</html>
