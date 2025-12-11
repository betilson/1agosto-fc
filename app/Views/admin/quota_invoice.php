<?php
// Quota Invoice / Factura de Cobrança de Quota
// Modern invoice design for quota billing

// Fetch payment settings from database
$db = new \App\Core\Database();
$conn = $db->connect();
$settingsStmt = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_group = 'payment'");
$paymentSettings = [];
while ($row = $settingsStmt->fetch(\PDO::FETCH_ASSOC)) {
    $paymentSettings[$row['setting_key']] = $row['setting_value'];
}

$memberNumber = str_pad($member['id'] ?? '0', 6, '0', STR_PAD_LEFT);
$invoiceNumber = 'FAT-' . date('Y') . '-' . str_pad($quota['id'] ?? '0', 5, '0', STR_PAD_LEFT);
$issueDate = date('d/m/Y');
$dueDate = isset($quota['due_date']) ? date('d/m/Y', strtotime($quota['due_date'])) : date('d/m/Y', strtotime('+30 days'));
$quotaMonth = isset($quota['month']) ? $quota['month'] : date('F Y');
$quotaValue = isset($quota['value']) ? number_format($quota['value'], 2, ',', '.') : '0,00';
$quotaStatus = $quota['status'] ?? 'pendente';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura <?= $invoiceNumber ?> - <?= htmlspecialchars($member['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', Arial, sans-serif; background: #e5e7eb; padding: 20px; font-size: 13px; color: #333; }
        
        .controls { position: fixed; top: 20px; right: 20px; display: flex; gap: 10px; z-index: 1000; }
        .btn { padding: 12px 20px; border: none; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s; }
        .btn-back { background: #6b7280; color: white; }
        .btn-print { background: #2563eb; color: white; }
        .btn-pdf { background: #dc2626; color: white; }
        
        .invoice {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: white;
            box-shadow: 0 0 25px rgba(0,0,0,0.15);
            padding: 40px;
            position: relative;
        }
        
        /* Header */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 3px solid #dc2626;
        }
        
        .company-info { display: flex; align-items: center; gap: 20px; }
        .logo { width: 80px; height: auto; }
        .company-details h1 { font-size: 20px; font-weight: 800; color: #111; margin-bottom: 5px; }
        .company-details p { font-size: 11px; color: #666; line-height: 1.6; }
        
        .invoice-title { text-align: right; }
        .invoice-title h2 { font-size: 32px; font-weight: 800; color: #dc2626; margin-bottom: 10px; letter-spacing: -1px; }
        .invoice-number { font-size: 14px; color: #666; font-weight: 600; }
        .invoice-number span { color: #111; font-weight: 700; }
        
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 10px;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-paid { background: #d1fae5; color: #065f46; }
        .status-overdue { background: #fee2e2; color: #991b1b; }
        
        /* Billing Info */
        .billing-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        
        .billing-box { flex: 1; }
        .billing-box h3 { font-size: 10px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; }
        .billing-box p { font-size: 13px; color: #333; line-height: 1.8; }
        .billing-box strong { color: #111; }
        
        .dates-box { text-align: right; }
        .date-row { display: flex; justify-content: flex-end; gap: 15px; margin-bottom: 8px; }
        .date-label { font-size: 11px; color: #666; }
        .date-value { font-size: 13px; font-weight: 600; color: #111; min-width: 100px; }
        
        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .items-table thead { background: #1f2937; }
        .items-table th {
            padding: 15px 20px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .items-table th:last-child { text-align: right; }
        
        .items-table tbody tr { border-bottom: 1px solid #e5e7eb; }
        .items-table tbody tr:hover { background: #f9fafb; }
        .items-table td {
            padding: 18px 20px;
            font-size: 13px;
            color: #333;
        }
        .items-table td:last-child { text-align: right; font-weight: 600; }
        
        .item-description { font-weight: 600; color: #111; }
        .item-period { font-size: 11px; color: #666; margin-top: 3px; }
        
        /* Totals */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 40px;
        }
        
        .totals-box { width: 300px; }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .total-row:last-child { border-bottom: none; }
        .total-label { font-size: 13px; color: #666; }
        .total-value { font-size: 14px; font-weight: 600; color: #111; }
        
        .grand-total {
            background: #dc2626;
            color: white;
            padding: 18px 20px;
            border-radius: 10px;
            margin-top: 10px;
        }
        .grand-total .total-label { color: rgba(255,255,255,0.9); font-size: 12px; font-weight: 500; }
        .grand-total .total-value { font-size: 24px; font-weight: 800; color: white; }
        
        /* Payment Info */
        .payment-section {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .payment-section h3 { font-size: 12px; font-weight: 700; color: #dc2626; text-transform: uppercase; margin-bottom: 15px; }
        .payment-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .payment-item { display: block; }
        .payment-item label { font-size: 10px; color: #666; text-transform: uppercase; display: block; margin-bottom: 5px; }
        .payment-item span { font-size: 14px; font-weight: 600; color: #111; }
        
        /* Notes */
        .notes-section {
            padding: 20px;
            background: #fefce8;
            border-left: 4px solid #eab308;
            border-radius: 0 8px 8px 0;
            margin-bottom: 30px;
        }
        .notes-section h4 { font-size: 11px; font-weight: 700; color: #854d0e; margin-bottom: 8px; }
        .notes-section p { font-size: 12px; color: #713f12; line-height: 1.6; }
        
        /* Footer */
        .invoice-footer {
            text-align: center;
            padding-top: 30px;
            border-top: 2px solid #e5e7eb;
        }
        .footer-text { font-size: 11px; color: #888; line-height: 1.8; }
        .footer-text strong { color: #666; }
        
        @media print {
            body { background: white; padding: 0; }
            .controls { display: none !important; }
            .invoice { box-shadow: none; width: 100%; padding: 30px; }
            @page { size: A4; margin: 0; }
        }
    </style>
</head>
<body>
    <div class="controls">
        <button onclick="window.history.back()" class="btn btn-back">← Voltar</button>
        <button onclick="window.print()" class="btn btn-print">🖨️ Imprimir</button>
        <button onclick="downloadPDF()" class="btn btn-pdf">📥 Baixar PDF</button>
    </div>
    
    <div class="invoice" id="invoice-content">
        <!-- Header -->
        <div class="invoice-header">
            <div class="company-info">
                <img src="<?= url('assets/img/logo.png') ?>" alt="1º de Agosto" class="logo">
                <div class="company-details">
                    <h1>Clube 1º de Agosto</h1>
                    <p>
                        Clube Desportivo de Angola<br>
                        Luanda, Angola<br>
                        CNPJ: 000.000.000/0001-00
                    </p>
                </div>
            </div>
            <div class="invoice-title">
                <h2>FACTURA</h2>
                <div class="invoice-number">Nº: <span><?= $invoiceNumber ?></span></div>
                <div class="status-badge status-<?= $quotaStatus ?>">
                    <?php 
                    if ($quotaStatus === 'paid') echo '✓ Pago';
                    elseif ($quotaStatus === 'overdue') echo '⚠ Vencido';
                    else echo '◷ Pendente';
                    ?>
                </div>
            </div>
        </div>
        
        <!-- Billing Info -->
        <div class="billing-section">
            <div class="billing-box">
                <h3>Facturado a</h3>
                <p>
                    <strong><?= htmlspecialchars($member['name']) ?></strong><br>
                    Sócio Nº: <?= $memberNumber ?><br>
                    <?php if (!empty($member['email'])): ?>Email: <?= htmlspecialchars($member['email']) ?><br><?php endif; ?>
                    <?php if (!empty($member['phone'])): ?>Tel: <?= htmlspecialchars($member['phone']) ?><br><?php endif; ?>
                    <?php if (!empty($member['address'])): ?><?= htmlspecialchars($member['address']) ?><br><?php endif; ?>
                    <?php if (!empty($member['municipality']) || !empty($member['province'])): ?>
                        <?= htmlspecialchars($member['municipality'] ?? '') ?>, <?= htmlspecialchars($member['province'] ?? '') ?>
                    <?php endif; ?>
                </p>
            </div>
            <div class="billing-box dates-box">
                <div class="date-row">
                    <span class="date-label">Data de Emissão:</span>
                    <span class="date-value"><?= $issueDate ?></span>
                </div>
                <div class="date-row">
                    <span class="date-label">Data de Vencimento:</span>
                    <span class="date-value"><?= $dueDate ?></span>
                </div>
                <div class="date-row">
                    <span class="date-label">Categoria:</span>
                    <span class="date-value"><?= htmlspecialchars($member['category'] ?? 'N/A') ?></span>
                </div>
            </div>
        </div>
        
        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 50%">Descrição</th>
                    <th>Quantidade</th>
                    <th>Preço Unit.</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="item-description">Quota Mensal de Sócio</div>
                        <div class="item-period">Período: <?= htmlspecialchars($quotaMonth) ?></div>
                    </td>
                    <td>1</td>
                    <td><?= $quotaValue ?> Kz</td>
                    <td><?= $quotaValue ?> Kz</td>
                </tr>
            </tbody>
        </table>
        
        <!-- Totals -->
        <div class="totals-section">
            <div class="totals-box">
                <div class="total-row">
                    <span class="total-label">Subtotal</span>
                    <span class="total-value"><?= $quotaValue ?> Kz</span>
                </div>
                <div class="total-row">
                    <span class="total-label">IVA (0%)</span>
                    <span class="total-value">0,00 Kz</span>
                </div>
                <div class="grand-total">
                    <div class="total-row" style="border: none; padding: 0;">
                        <span class="total-label">Total a Pagar</span>
                        <span class="total-value"><?= $quotaValue ?> Kz</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Payment Info -->
        <div class="payment-section">
            <h3>Informações de Pagamento</h3>
            <div class="payment-grid">
                <div class="payment-item">
                    <label>IBAN</label>
                    <span><?= htmlspecialchars($paymentSettings['iban'] ?? 'Não configurado') ?></span>
                </div>
                <div class="payment-item">
                    <label>Referência Multicaixa</label>
                    <span><?= htmlspecialchars($paymentSettings['multicaixa_ref'] ?? 'Não configurado') ?></span>
                </div>
                <div class="payment-item">
                    <label>Telefone Pagamento</label>
                    <span><?= htmlspecialchars($paymentSettings['payment_phone'] ?? 'Não configurado') ?></span>
                </div>
            </div>
        </div>
        

        
        <!-- Footer -->
        <div class="invoice-footer">
            <p class="footer-text">
                <strong>Clube Desportivo 1º de Agosto</strong><br>
                Este documento serve como comprovativo de cobrança de quota<br>
                Gerado em: <?= date('d/m/Y H:i') ?>
            </p>
        </div>
    </div>
    
    <script>
        function downloadPDF() {
            const element = document.getElementById('invoice-content');
            const btn = document.querySelector('.btn-pdf');
            btn.innerHTML = '⏳ Gerando...';
            btn.disabled = true;
            
            html2pdf().set({
                margin: 0,
                filename: 'Factura_<?= $invoiceNumber ?>.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            }).from(element).save().then(() => {
                btn.innerHTML = '📥 Baixar PDF';
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>
