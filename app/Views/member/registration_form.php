<?php
// Member Registration Form / Ficha de Inscrição - Full Page Version

$bankName = '';
if (!empty($member['bank_id'])) {
    try {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        $bankStmt = $conn->prepare("SELECT abbreviation FROM banks WHERE id = ?");
        $bankStmt->execute([$member['bank_id']]);
        $bankData = $bankStmt->fetch(\PDO::FETCH_ASSOC);
        if ($bankData) $bankName = $bankData['abbreviation'];
    } catch (\Exception $e) {}
}

$memberNumber = str_pad($member['id'] ?? '0', 6, '0', STR_PAD_LEFT);
$registrationDate = isset($member['created_at']) ? date('d/m/Y', strtotime($member['created_at'])) : date('d/m/Y');
$category = $member['category'] ?? 'Civil';
$isMilitary = (stripos($category, 'general') !== false || stripos($category, 'oficial') !== false || stripos($category, 'sargento') !== false);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha de Inscrição - <?= htmlspecialchars($member['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', Arial, sans-serif; background: #ddd; padding: 15px; font-size: 13px; color: #333; }
        
        .controls { position: fixed; top: 15px; right: 15px; display: flex; gap: 8px; z-index: 1000; }
        .btn { padding: 12px 20px; border: none; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; }
        .btn-back { background: #6b7280; color: white; }
        .btn-print { background: #2563eb; color: white; }
        .btn-pdf { background: #dc2626; color: white; }
        
        .document { 
            width: 210mm; 
            height: 297mm; 
            margin: 0 auto; 
            background: white; 
            box-shadow: 0 0 20px rgba(0,0,0,0.2); 
            padding: 25px 35px; 
            display: flex;
            flex-direction: column;
        }
        
        /* Header - Compact */
        .header { text-align: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 2px solid #dc2626; }
        .logo { width: 65px; height: auto; margin-bottom: 6px; }
        .club-name { font-size: 11px; font-weight: 600; color: #555; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 8px; }
        .doc-title { font-size: 22px; font-weight: 700; color: #dc2626; margin-bottom: 3px; }
        .doc-subtitle { font-size: 10px; color: #777; }
        .member-number { background: #dc2626; color: white; display: inline-block; padding: 8px 25px; border-radius: 20px; font-size: 14px; font-weight: 700; margin-top: 12px; }
        
        /* Main Content - Flex grow to fill space */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        
        /* Photo Section - Compact */
        .photo-section { display: flex; gap: 20px; margin-bottom: 15px; padding-bottom: 12px; border-bottom: 1px solid #e5e5e5; }
        .photo-box { width: 85px; height: 105px; border: 2px solid #ddd; background: #f5f5f5; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 10px; color: #999; }
        .photo-box img { width: 100%; height: 100%; object-fit: cover; }
        .photo-info { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .member-name-display { font-size: 18px; font-weight: 700; color: #111; margin-bottom: 5px; }
        .member-category { display: inline-block; padding: 4px 12px; background: #fef3c7; color: #92400e; font-size: 10px; font-weight: 600; border-radius: 10px; text-transform: uppercase; width: fit-content; }
        .member-category.civil { background: #dbeafe; color: #1e40af; }
        .quick-info { display: flex; gap: 30px; margin-top: 12px; font-size: 13px; color: #555; }
        
        /* Sections - Compact */
        .section { margin-bottom: 14px; }
        .section-title { font-size: 11px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 8px; padding-bottom: 4px; border-bottom: 1px solid #eee; }
        
        /* Fields */
        .field-row { display: flex; gap: 20px; margin-bottom: 10px; }
        .field { flex: 1; }
        .field-label { font-size: 9px; color: #666; margin-bottom: 3px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 500; }
        .field-value { font-size: 13px; color: #111; padding: 6px 0; border-bottom: 1px solid #333; min-height: 22px; }
        .field-value.empty { color: #aaa; font-style: italic; }
        
        /* Quota Stats */
        .quota-section { display: flex; gap: 15px; margin-top: 5px; }
        .quota-box { flex: 1; text-align: center; padding: 12px 10px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 6px; }
        .quota-box.paid { background: #d1fae5; border-color: #6ee7b7; }
        .quota-box.pending { background: #fef3c7; border-color: #fcd34d; }
        .quota-value { font-size: 22px; font-weight: 800; color: #111; }
        .quota-label { font-size: 9px; color: #666; text-transform: uppercase; margin-top: 3px; font-weight: 500; }
        
        /* Footer - Fixed at bottom */
        .footer { margin-top: auto; padding-top: 20px; border-top: 2px solid #ddd; }
        .signatures { display: flex; gap: 50px; margin-bottom: 20px; }
        .signature-box { flex: 1; text-align: center; }
        .signature-line { border-bottom: 1px solid #333; height: 50px; margin-bottom: 8px; }
        .signature-label { font-size: 10px; color: #555; text-transform: uppercase; font-weight: 500; }
        .footer-text { text-align: center; font-size: 10px; color: #888; line-height: 1.6; }
        
        @media print {
            body { background: white; padding: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .controls { display: none !important; }
            .document { box-shadow: none; width: 100%; height: 100vh; padding: 25px 35px; }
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
    
    <div class="document" id="registration-form">
        <div class="header">
            <img src="<?= url('assets/img/logo.png') ?>" alt="1º de Agosto" class="logo">
            <div class="club-name">Clube Desportivo 1º de Agosto</div>
            <div class="doc-title">Ficha de Inscrição</div>
            <div class="doc-subtitle">Documento Oficial de Registo de Sócio</div>
            <div class="member-number">Sócio Nº <?= $memberNumber ?></div>
        </div>
        
        <div class="main-content">
            <div class="photo-section">
                <div class="photo-box">
                    <?php if (!empty($member['profile_photo'])): ?>
                        <img src="<?= url('public/' . $member['profile_photo']) ?>" alt="Foto">
                    <?php else: ?>
                        Foto 3x4
                    <?php endif; ?>
                </div>
                <div class="photo-info">
                    <div class="member-name-display"><?= htmlspecialchars($member['name']) ?></div>
                    <span class="member-category <?= !$isMilitary ? 'civil' : '' ?>"><?= htmlspecialchars($category) ?></span>
                    <div class="quick-info">
                        <span><strong>Cartão:</strong> <?= htmlspecialchars($member['card_type'] ?? 'Standard') ?></span>
                        <span><strong>Data de Inscrição:</strong> <?= $registrationDate ?></span>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Dados Pessoais</div>
                <div class="field-row">
                    <div class="field"><div class="field-label">Nome Completo</div><div class="field-value"><?= htmlspecialchars($member['name']) ?></div></div>
                </div>
                <div class="field-row">
                    <div class="field"><div class="field-label">Email</div><div class="field-value"><?= htmlspecialchars($member['email']) ?></div></div>
                    <div class="field"><div class="field-label">Telefone</div><div class="field-value <?= empty($member['phone'])?'empty':'' ?>"><?= htmlspecialchars($member['phone'] ?? '—') ?></div></div>
                    <div class="field"><div class="field-label">Bilhete de Identidade</div><div class="field-value <?= empty($member['bi'])?'empty':'' ?>"><?= htmlspecialchars($member['bi'] ?? '—') ?></div></div>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Localização</div>
                <div class="field-row">
                    <div class="field"><div class="field-label">Província</div><div class="field-value <?= empty($member['province'])?'empty':'' ?>"><?= htmlspecialchars($member['province'] ?? '—') ?></div></div>
                    <div class="field"><div class="field-label">Município</div><div class="field-value <?= empty($member['municipality'])?'empty':'' ?>"><?= htmlspecialchars($member['municipality'] ?? '—') ?></div></div>
                    <div class="field"><div class="field-label">Endereço Completo</div><div class="field-value <?= empty($member['address'])?'empty':'' ?>"><?= htmlspecialchars($member['address'] ?? '—') ?></div></div>
                </div>
            </div>
            
            <?php if ($isMilitary): ?>
            <div class="section">
                <div class="section-title">Informação Militar</div>
                <div class="field-row">
                    <div class="field"><div class="field-label">NIP</div><div class="field-value <?= empty($member['nip'])?'empty':'' ?>"><?= htmlspecialchars($member['nip'] ?? '—') ?></div></div>
                    <div class="field"><div class="field-label">Patente</div><div class="field-value <?= empty($member['military_rank'])?'empty':'' ?>"><?= htmlspecialchars($member['military_rank'] ?? '—') ?></div></div>
                    <div class="field"><div class="field-label">Unidade Militar</div><div class="field-value <?= empty($member['unit'])?'empty':'' ?>"><?= htmlspecialchars($member['unit'] ?? '—') ?></div></div>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="section">
                <div class="section-title">Dados Bancários</div>
                <div class="field-row">
                    <div class="field"><div class="field-label">Banco</div><div class="field-value <?= empty($bankName)?'empty':'' ?>"><?= htmlspecialchars($bankName ?: '—') ?></div></div>
                    <div class="field"><div class="field-label">Número da Conta</div><div class="field-value <?= empty($member['account_number'])?'empty':'' ?>"><?= htmlspecialchars($member['account_number'] ?? '—') ?></div></div>
                    <div class="field"><div class="field-label">IBAN</div><div class="field-value <?= empty($member['iban'])?'empty':'' ?>"><?= htmlspecialchars($member['iban'] ?? '—') ?></div></div>
                </div>
            </div>
            
            <div class="section">
                <div class="section-title">Resumo de Quotas</div>
                <div class="quota-section">
                    <div class="quota-box"><div class="quota-value"><?= $quotaStats['total'] ?? 0 ?></div><div class="quota-label">Total de Quotas</div></div>
                    <div class="quota-box paid"><div class="quota-value"><?= $quotaStats['paid'] ?? 0 ?></div><div class="quota-label">Quotas Pagas</div></div>
                    <div class="quota-box pending"><div class="quota-value"><?= $quotaStats['pending'] ?? 0 ?></div><div class="quota-label">Quotas Pendentes</div></div>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <div class="signatures">
                <div class="signature-box"><div class="signature-line"></div><div class="signature-label">Assinatura do Sócio</div></div>
                <div class="signature-box"><div class="signature-line"></div><div class="signature-label">Assinatura e Carimbo da Administração</div></div>
            </div>
            <div class="footer-text">
                <strong>Clube Desportivo 1º de Agosto</strong><br>
                Este documento é válido como comprovativo de inscrição de sócio<br>
                Gerado em: <?= date('d/m/Y H:i') ?>
            </div>
        </div>
    </div>
    
    <script>
        function downloadPDF() {
            const element = document.getElementById('registration-form');
            const btn = document.querySelector('.btn-pdf');
            btn.innerHTML = '⏳ Gerando...';
            btn.disabled = true;
            
            html2pdf().set({
                margin: 0,
                filename: 'Ficha_Inscricao_<?= $memberNumber ?>.pdf',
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
