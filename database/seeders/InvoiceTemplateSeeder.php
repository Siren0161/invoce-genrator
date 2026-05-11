<?php

namespace Database\Seeders;

use App\Models\InvoiceTemplate;
use Illuminate\Database\Seeder;

class InvoiceTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            ['name' => 'Classic Indigo', 'primary' => '#3949ab', 'accent' => '#eef2ff', 'ink' => '#111827', 'muted' => '#6b7280'],
            ['name' => 'Royal Purple', 'primary' => '#6d28d9', 'accent' => '#f3e8ff', 'ink' => '#1f2937', 'muted' => '#6b7280'],
            ['name' => 'Ocean Blue', 'primary' => '#0369a1', 'accent' => '#e0f2fe', 'ink' => '#0f172a', 'muted' => '#64748b'],
            ['name' => 'Emerald Pro', 'primary' => '#047857', 'accent' => '#dcfce7', 'ink' => '#111827', 'muted' => '#4b5563'],
            ['name' => 'Sunset Orange', 'primary' => '#c2410c', 'accent' => '#ffedd5', 'ink' => '#111827', 'muted' => '#57534e'],
            ['name' => 'Slate Minimal', 'primary' => '#334155', 'accent' => '#e2e8f0', 'ink' => '#0f172a', 'muted' => '#475569'],
            ['name' => 'Rose Gold', 'primary' => '#be185d', 'accent' => '#fce7f3', 'ink' => '#1f2937', 'muted' => '#6b7280'],
            ['name' => 'Teal Corporate', 'primary' => '#0f766e', 'accent' => '#ccfbf1', 'ink' => '#0f172a', 'muted' => '#475569'],
            ['name' => 'Midnight Black', 'primary' => '#111827', 'accent' => '#f3f4f6', 'ink' => '#111827', 'muted' => '#6b7280'],
            ['name' => 'Modern Sky', 'primary' => '#2563eb', 'accent' => '#dbeafe', 'ink' => '#0f172a', 'muted' => '#64748b'],
        ];

        foreach ($themes as $index => $theme) {
            $templateName = 'Template '.($index + 1).' - '.$theme['name'];
            InvoiceTemplate::updateOrCreate(
                ['name' => $templateName],
                ['template_html' => $this->buildTemplate($theme, $templateName)]
            );
        }
    }

    private function buildTemplate(array $theme, string $templateName): string
    {
        return <<<HTML
<div style="font-family: DejaVu Sans, sans-serif; color: {$theme['ink']}; width: 100%; margin: 0; padding: 12px; border: 1px solid #e5e7eb; border-radius: 10px; background: #ffffff; box-sizing: border-box;">
  <div style="background: {$theme['primary']}; color: #ffffff; padding: 14px 16px; border-radius: 8px;">
    <table style="width: 100%; border-collapse: collapse;">
      <tr>
        <td style="vertical-align: top;">
          <div style="font-size: 22px; font-weight: 700; letter-spacing: 0.4px;">TAX INVOICE</div>
        </td>
        <td style="text-align: right; vertical-align: top;">
          <div style="font-size: 12px;">Invoice #: <strong>INV-{{ str_pad(\$invoice->id, 4, '0', STR_PAD_LEFT) }}</strong></div>
          <div style="font-size: 12px; margin-top: 4px;">Date: <strong>{{ \$invoice->invoice_date->format('d M Y') }}</strong></div>
          <div style="font-size: 12px; margin-top: 4px;">Status: <strong>{{ strtoupper(\$invoice->payment_status) }}</strong></div>
        </td>
      </tr>
    </table>
  </div>

  <div style="margin-top: 14px; background: {$theme['accent']}; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px;">
    <table style="width:100%; border-collapse: collapse;">
      <tr>
        <td style="width: 55%; vertical-align: top; padding-right: 10px;">
          <div style="font-size: 11px; color: {$theme['muted']}; text-transform: uppercase; letter-spacing: 0.5px;">Bill To</div>
          <div style="font-size: 16px; font-weight: 700; margin-top: 4px;">{{ \$invoice->client->name }}</div>
          <div style="font-size: 12px; margin-top: 6px; white-space: pre-line;">{{ \$invoice->client->address }}</div>
          <div style="font-size: 12px; margin-top: 6px;"><strong>GSTIN:</strong> {{ \$invoice->client->gst_number ?: 'N/A (Individual)' }}</div>
        </td>
        <td style="width: 45%; vertical-align: top;">
          <div style="font-size: 11px; color: {$theme['muted']}; text-transform: uppercase; letter-spacing: 0.5px;">Payment Snapshot</div>
          <div style="margin-top: 8px; border: 1px solid #d1d5db; border-radius: 6px; background: #ffffff; padding: 8px;">
            <table style="width:100%; border-collapse: collapse; font-size: 12px;">
              <tr><td style="padding: 4px 0;">Subtotal</td><td style="text-align: right; padding: 4px 0;"><strong>Rs {{ number_format((float)\$invoice->total_amount, 2) }}</strong></td></tr>
              <tr><td style="padding: 4px 0;">GST (18%)</td><td style="text-align: right; padding: 4px 0;"><strong>Rs {{ number_format((float)\$invoice->gst_amount, 2) }}</strong></td></tr>
              <tr><td style="padding: 4px 0;">Paid</td><td style="text-align: right; padding: 4px 0;"><strong>Rs {{ number_format((float)\$invoice->paid_amount, 2) }}</strong></td></tr>
              <tr><td style="padding: 6px 0 0 0; border-top: 1px solid #d1d5db; font-weight: 700;">Due</td><td style="text-align: right; padding: 6px 0 0 0; border-top: 1px solid #d1d5db; font-weight: 700;">Rs {{ number_format((float)\$invoice->due_amount, 2) }}</td></tr>
            </table>
          </div>
        </td>
      </tr>
    </table>
  </div>

</div>
HTML;
    }
}
