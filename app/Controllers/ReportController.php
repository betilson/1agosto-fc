<?php

namespace App\Controllers;

use App\Core\Database;
use PDO;

class ReportController extends AdminController
{
    private $conn;
    
    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    /**
     * Reports index page
     */
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            exit;
        }

        $this->view('admin/reports/index', []);
    }

    /**
     * Generate PDF header
     */
    private function pdfHeader($title, $subtitle = '')
    {
        $date = date('d/m/Y H:i');
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>{$title} - 1º de Agosto</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { 
                    font-family: 'Segoe UI', Arial, sans-serif; 
                    font-size: 11px; 
                    line-height: 1.4;
                    color: #333;
                    background: white;
                }
                .header {
                    background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
                    color: white;
                    padding: 30px 40px;
                    margin-bottom: 30px;
                }
                .header h1 {
                    font-size: 24px;
                    font-weight: 700;
                    margin-bottom: 5px;
                }
                .header .subtitle {
                    font-size: 13px;
                    opacity: 0.9;
                }
                .header .logo {
                    display: flex;
                    align-items: center;
                    gap: 15px;
                    margin-bottom: 15px;
                }
                .header .logo-text {
                    font-size: 18px;
                    font-weight: 800;
                    letter-spacing: 1px;
                }
                .header .date {
                    font-size: 11px;
                    opacity: 0.8;
                    margin-top: 10px;
                }
                .content {
                    padding: 0 40px 40px;
                }
                .section {
                    margin-bottom: 30px;
                }
                .section-title {
                    font-size: 14px;
                    font-weight: 700;
                    color: #dc2626;
                    border-bottom: 2px solid #dc2626;
                    padding-bottom: 8px;
                    margin-bottom: 15px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
                th {
                    background: #f3f4f6;
                    font-weight: 600;
                    text-align: left;
                    padding: 10px 12px;
                    border: 1px solid #e5e7eb;
                    font-size: 10px;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    color: #374151;
                }
                td {
                    padding: 10px 12px;
                    border: 1px solid #e5e7eb;
                    vertical-align: top;
                }
                tr:nth-child(even) {
                    background: #f9fafb;
                }
                .stat-box {
                    display: inline-block;
                    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
                    padding: 15px 25px;
                    border-radius: 10px;
                    margin-right: 15px;
                    margin-bottom: 15px;
                    text-align: center;
                    min-width: 120px;
                }
                .stat-box .value {
                    font-size: 24px;
                    font-weight: 800;
                    color: #dc2626;
                }
                .stat-box .label {
                    font-size: 10px;
                    color: #6b7280;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    margin-top: 5px;
                }
                .badge {
                    display: inline-block;
                    padding: 3px 8px;
                    border-radius: 12px;
                    font-size: 9px;
                    font-weight: 600;
                    text-transform: uppercase;
                }
                .badge-success { background: #dcfce7; color: #166534; }
                .badge-warning { background: #fef3c7; color: #92400e; }
                .badge-danger { background: #fee2e2; color: #991b1b; }
                .badge-info { background: #dbeafe; color: #1e40af; }
                .footer {
                    text-align: center;
                    padding: 20px;
                    border-top: 1px solid #e5e7eb;
                    color: #9ca3af;
                    font-size: 10px;
                    margin-top: 30px;
                }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
                .font-bold { font-weight: 700; }
                .text-red { color: #dc2626; }
                .text-green { color: #16a34a; }
                .total-row {
                    background: #fef2f2 !important;
                    font-weight: 700;
                }
                @media print {
                    body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
                    .header { background: #dc2626 !important; }
                }
            </style>
        </head>
        <body>
            <div class='header'>
                <div class='logo'>
                    <div class='logo-text'>🏆 CLUBE DESPORTIVO 1º DE AGOSTO</div>
                </div>
                <h1>{$title}</h1>
                " . ($subtitle ? "<p class='subtitle'>{$subtitle}</p>" : "") . "
                <p class='date'>Gerado em: {$date}</p>
            </div>
            <div class='content'>
        ";
    }

    /**
     * Generate PDF footer
     */
    private function pdfFooter()
    {
        return "
            </div>
            <div class='footer'>
                <p>Clube Desportivo 1º de Agosto &copy; " . date('Y') . " - Documento gerado automaticamente</p>
                <p style='margin-top: 5px;'>Este documento é confidencial e destinado apenas para uso interno.</p>
            </div>
            <script>window.onload = function() { window.print(); }</script>
        </body>
        </html>
        ";
    }

    /**
     * Members Report
     */
    public function membersReport()
    {
        if (!$this->checkAuth()) return;

        $stmt = $this->conn->query("
            SELECT m.*, u.name, u.email, u.created_at as user_created
            FROM members m
            JOIN users u ON m.user_id = u.id
            ORDER BY u.name ASC
        ");
        $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $totalMembers = count($members);
        $activeMembers = count(array_filter($members, fn($m) => $m['status'] === 'active'));
        
        $html = $this->pdfHeader('Relatório de Sócios', "Total de {$totalMembers} sócios registados");
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>Resumo</h3>
                <div class='stat-box'>
                    <div class='value'>{$totalMembers}</div>
                    <div class='label'>Total Sócios</div>
                </div>
                <div class='stat-box'>
                    <div class='value'>{$activeMembers}</div>
                    <div class='label'>Activos</div>
                </div>
                <div class='stat-box'>
                    <div class='value'>" . ($totalMembers - $activeMembers) . "</div>
                    <div class='label'>Inactivos</div>
                </div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>Lista de Sócios</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Data Registo</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
        ";
        
        $i = 1;
        foreach ($members as $member) {
            $status = $member['status'] === 'active' 
                ? "<span class='badge badge-success'>Activo</span>" 
                : "<span class='badge badge-danger'>Inactivo</span>";
            $date = date('d/m/Y', strtotime($member['user_created']));
            
            $html .= "
                <tr>
                    <td>{$i}</td>
                    <td class='font-bold'>" . htmlspecialchars($member['name']) . "</td>
                    <td>" . htmlspecialchars($member['email']) . "</td>
                    <td>" . htmlspecialchars($member['phone'] ?? '-') . "</td>
                    <td>{$date}</td>
                    <td>{$status}</td>
                </tr>
            ";
            $i++;
        }
        
        $html .= "</tbody></table></div>";
        $html .= $this->pdfFooter();
        
        echo $html;
    }

    /**
     * Revenue Report
     */
    public function revenueReport()
    {
        if (!$this->checkAuth()) return;

        $currentYear = date('Y');
        $currentMonth = date('n');
        
        // Get paid quotas by month
        $stmt = $this->conn->prepare("
            SELECT 
                MONTH(paid_at) as month,
                COUNT(*) as count,
                SUM(amount) as total
            FROM member_quotas
            WHERE status = 'paid' AND YEAR(paid_at) = :year
            GROUP BY MONTH(paid_at)
            ORDER BY month ASC
        ");
        $stmt->execute([':year' => $currentYear]);
        $monthlyRevenue = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Total revenue
        $stmt = $this->conn->query("SELECT SUM(amount) as total FROM member_quotas WHERE status = 'paid'");
        $totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // This month revenue
        $stmt = $this->conn->prepare("
            SELECT SUM(amount) as total FROM member_quotas 
            WHERE status = 'paid' AND MONTH(paid_at) = :month AND YEAR(paid_at) = :year
        ");
        $stmt->execute([':month' => $currentMonth, ':year' => $currentYear]);
        $monthRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        $months = ['', 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 
                   'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
        
        $html = $this->pdfHeader('Relatório de Receitas', "Ano de {$currentYear}");
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>Resumo Financeiro</h3>
                <div class='stat-box'>
                    <div class='value'>" . number_format($totalRevenue, 0, ',', '.') . " Kz</div>
                    <div class='label'>Receita Total</div>
                </div>
                <div class='stat-box'>
                    <div class='value'>" . number_format($monthRevenue, 0, ',', '.') . " Kz</div>
                    <div class='label'>Este Mês</div>
                </div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>Receitas por Mês - {$currentYear}</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Mês</th>
                            <th class='text-center'>Quotas Pagas</th>
                            <th class='text-right'>Valor Total</th>
                        </tr>
                    </thead>
                    <tbody>
        ";
        
        $yearTotal = 0;
        foreach ($monthlyRevenue as $row) {
            $yearTotal += $row['total'];
            $html .= "
                <tr>
                    <td class='font-bold'>{$months[$row['month']]}</td>
                    <td class='text-center'>{$row['count']}</td>
                    <td class='text-right'>" . number_format($row['total'], 0, ',', '.') . " Kz</td>
                </tr>
            ";
        }
        
        $html .= "
                <tr class='total-row'>
                    <td class='font-bold'>TOTAL {$currentYear}</td>
                    <td></td>
                    <td class='text-right font-bold text-red'>" . number_format($yearTotal, 0, ',', '.') . " Kz</td>
                </tr>
            </tbody></table></div>";
        
        $html .= $this->pdfFooter();
        echo $html;
    }

    /**
     * Shop Report
     */
    public function shopReport()
    {
        if (!$this->checkAuth()) return;

        $stmt = $this->conn->query("SELECT * FROM products ORDER BY category, name");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $totalProducts = count($products);
        $totalStock = array_sum(array_column($products, 'stock'));
        $lowStock = count(array_filter($products, fn($p) => $p['stock'] < 10));
        
        $html = $this->pdfHeader('Relatório da Loja', "{$totalProducts} produtos no catálogo");
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>Resumo do Stock</h3>
                <div class='stat-box'>
                    <div class='value'>{$totalProducts}</div>
                    <div class='label'>Produtos</div>
                </div>
                <div class='stat-box'>
                    <div class='value'>{$totalStock}</div>
                    <div class='label'>Stock Total</div>
                </div>
                <div class='stat-box'>
                    <div class='value'>{$lowStock}</div>
                    <div class='label'>Stock Baixo</div>
                </div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>Catálogo de Produtos</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Categoria</th>
                            <th class='text-right'>Preço</th>
                            <th class='text-center'>Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
        ";
        
        foreach ($products as $product) {
            $stockBadge = $product['stock'] < 10 
                ? "<span class='badge badge-warning'>Baixo</span>"
                : "<span class='badge badge-success'>OK</span>";
            
            $html .= "
                <tr>
                    <td class='font-bold'>" . htmlspecialchars($product['name']) . "</td>
                    <td>" . htmlspecialchars($product['category']) . "</td>
                    <td class='text-right'>" . number_format($product['price'], 0, ',', '.') . " Kz</td>
                    <td class='text-center'>{$product['stock']}</td>
                    <td>{$stockBadge}</td>
                </tr>
            ";
        }
        
        $html .= "</tbody></table></div>";
        $html .= $this->pdfFooter();
        echo $html;
    }

    /**
     * Games Report
     */
    public function gamesReport()
    {
        if (!$this->checkAuth()) return;

        $stmt = $this->conn->query("SELECT * FROM games ORDER BY date_time DESC");
        $games = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $totalGames = count($games);
        $upcomingGames = count(array_filter($games, fn($g) => strtotime($g['date_time']) >= time()));
        
        $html = $this->pdfHeader('Relatório de Jogos', "Época 2024/2025");
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>Resumo</h3>
                <div class='stat-box'>
                    <div class='value'>{$totalGames}</div>
                    <div class='label'>Total Jogos</div>
                </div>
                <div class='stat-box'>
                    <div class='value'>{$upcomingGames}</div>
                    <div class='label'>Próximos</div>
                </div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>Calendário de Jogos</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Competição</th>
                            <th>Adversário</th>
                            <th class='text-center'>Resultado</th>
                            <th>Local</th>
                        </tr>
                    </thead>
                    <tbody>
        ";
        
        foreach ($games as $game) {
            $date = date('d/m/Y H:i', strtotime($game['date_time']));
            $isPast = strtotime($game['date_time']) < time();
            $result = $isPast && isset($game['home_score']) 
                ? "{$game['home_score']} - {$game['away_score']}"
                : "<span class='badge badge-info'>Por jogar</span>";
            
            $html .= "
                <tr>
                    <td class='font-bold'>{$date}</td>
                    <td>" . htmlspecialchars($game['competition'] ?? $game['league'] ?? 'Liga') . "</td>
                    <td>" . htmlspecialchars($game['opponent']) . "</td>
                    <td class='text-center'>{$result}</td>
                    <td>" . htmlspecialchars($game['location'] ?? $game['venue'] ?? 'Casa') . "</td>
                </tr>
            ";
        }
        
        $html .= "</tbody></table></div>";
        $html .= $this->pdfFooter();
        echo $html;
    }

    /**
     * Bank Invoices Report
     */
    public function bankInvoicesReport()
    {
        if (!$this->checkAuth()) return;

        $stmt = $this->conn->query("
            SELECT mq.*, u.name as member_name, q.name as quota_name, b.name as bank_name
            FROM member_quotas mq
            JOIN members m ON mq.member_id = m.id
            JOIN users u ON m.user_id = u.id
            JOIN quotas q ON mq.quota_id = q.id
            LEFT JOIN banks b ON m.bank_id = b.id
            WHERE mq.invoice_sent = 1
            ORDER BY mq.sent_to_bank_at DESC
        ");
        $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $total = array_sum(array_column($invoices, 'amount'));
        
        $html = $this->pdfHeader('Relatório de Facturas Bancárias', count($invoices) . " facturas enviadas");
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>Resumo</h3>
                <div class='stat-box'>
                    <div class='value'>" . count($invoices) . "</div>
                    <div class='label'>Facturas Enviadas</div>
                </div>
                <div class='stat-box'>
                    <div class='value'>" . number_format($total, 0, ',', '.') . " Kz</div>
                    <div class='label'>Valor Total</div>
                </div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>Facturas Enviadas</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Data Envio</th>
                            <th>Sócio</th>
                            <th>Banco</th>
                            <th>Período</th>
                            <th class='text-right'>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
        ";
        
        foreach ($invoices as $inv) {
            $sentDate = $inv['sent_to_bank_at'] ? date('d/m/Y', strtotime($inv['sent_to_bank_at'])) : '-';
            $html .= "
                <tr>
                    <td>{$sentDate}</td>
                    <td class='font-bold'>" . htmlspecialchars($inv['member_name']) . "</td>
                    <td>" . htmlspecialchars($inv['bank_name'] ?? '-') . "</td>
                    <td>{$inv['month']}/{$inv['year']}</td>
                    <td class='text-right'>" . number_format($inv['amount'], 0, ',', '.') . " Kz</td>
                </tr>
            ";
        }
        
        $html .= "
            <tr class='total-row'>
                <td colspan='4' class='text-right font-bold'>TOTAL:</td>
                <td class='text-right font-bold text-red'>" . number_format($total, 0, ',', '.') . " Kz</td>
            </tr>
        </tbody></table></div>";
        
        $html .= $this->pdfFooter();
        echo $html;
    }

    /**
     * Payments Report
     */
    public function paymentsReport()
    {
        if (!$this->checkAuth()) return;

        $stmt = $this->conn->query("
            SELECT mq.*, u.name as member_name, q.name as quota_name
            FROM member_quotas mq
            JOIN members m ON mq.member_id = m.id
            JOIN users u ON m.user_id = u.id
            JOIN quotas q ON mq.quota_id = q.id
            WHERE mq.status = 'paid'
            ORDER BY mq.paid_at DESC
            LIMIT 200
        ");
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $total = array_sum(array_column($payments, 'amount'));
        
        $html = $this->pdfHeader('Histórico de Pagamentos', 'Últimos 200 pagamentos');
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>Resumo</h3>
                <div class='stat-box'>
                    <div class='value'>" . count($payments) . "</div>
                    <div class='label'>Pagamentos</div>
                </div>
                <div class='stat-box'>
                    <div class='value'>" . number_format($total, 0, ',', '.') . " Kz</div>
                    <div class='label'>Valor Total</div>
                </div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>Pagamentos Recebidos</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Data Pagamento</th>
                            <th>Sócio</th>
                            <th>Quota</th>
                            <th>Período</th>
                            <th class='text-right'>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
        ";
        
        foreach ($payments as $pay) {
            $paidDate = $pay['paid_at'] ? date('d/m/Y', strtotime($pay['paid_at'])) : '-';
            $html .= "
                <tr>
                    <td>{$paidDate}</td>
                    <td class='font-bold'>" . htmlspecialchars($pay['member_name']) . "</td>
                    <td>" . htmlspecialchars($pay['quota_name']) . "</td>
                    <td>{$pay['month']}/{$pay['year']}</td>
                    <td class='text-right'>" . number_format($pay['amount'], 0, ',', '.') . " Kz</td>
                </tr>
            ";
        }
        
        $html .= "
            <tr class='total-row'>
                <td colspan='4' class='text-right font-bold'>TOTAL:</td>
                <td class='text-right font-bold text-red'>" . number_format($total, 0, ',', '.') . " Kz</td>
            </tr>
        </tbody></table></div>";
        
        $html .= $this->pdfFooter();
        echo $html;
    }

    /**
     * Players Report
     */
    public function playersReport()
    {
        if (!$this->checkAuth()) return;

        $stmt = $this->conn->query("SELECT * FROM players ORDER BY position, name");
        $players = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $positions = [];
        foreach ($players as $p) {
            $pos = $p['position'] ?? 'Sem posição';
            $positions[$pos] = ($positions[$pos] ?? 0) + 1;
        }
        
        $html = $this->pdfHeader('Relatório do Plantel', count($players) . " jogadores");
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>Resumo por Posição</h3>
        ";
        
        foreach ($positions as $pos => $count) {
            $html .= "<div class='stat-box'><div class='value'>{$count}</div><div class='label'>{$pos}</div></div>";
        }
        
        $html .= "
            </div>
            
            <div class='section'>
                <h3 class='section-title'>Lista de Jogadores</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Nome</th>
                            <th>Posição</th>
                            <th>Nacionalidade</th>
                        </tr>
                    </thead>
                    <tbody>
        ";
        
        foreach ($players as $player) {
            $html .= "
                <tr>
                    <td class='text-center font-bold'>" . ($player['number'] ?? '-') . "</td>
                    <td class='font-bold'>" . htmlspecialchars($player['name']) . "</td>
                    <td>" . htmlspecialchars($player['position'] ?? '-') . "</td>
                    <td>" . htmlspecialchars($player['nationality'] ?? 'Angola') . "</td>
                </tr>
            ";
        }
        
        $html .= "</tbody></table></div>";
        $html .= $this->pdfFooter();
        echo $html;
    }

    /**
     * Admins Report
     */
    public function adminsReport()
    {
        if (!$this->checkAuth()) return;

        $stmt = $this->conn->query("SELECT * FROM users WHERE role = 'admin' ORDER BY name");
        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $html = $this->pdfHeader('Relatório de Administradores', count($admins) . " administradores");
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>Lista de Administradores</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Data Criação</th>
                        </tr>
                    </thead>
                    <tbody>
        ";
        
        foreach ($admins as $admin) {
            $created = date('d/m/Y', strtotime($admin['created_at']));
            $html .= "
                <tr>
                    <td class='font-bold'>" . htmlspecialchars($admin['name']) . "</td>
                    <td>" . htmlspecialchars($admin['email']) . "</td>
                    <td>" . htmlspecialchars($admin['phone'] ?? '-') . "</td>
                    <td>{$created}</td>
                </tr>
            ";
        }
        
        $html .= "</tbody></table></div>";
        $html .= $this->pdfFooter();
        echo $html;
    }

    /**
     * General Report (Executive Summary)
     */
    public function generalReport()
    {
        if (!$this->checkAuth()) return;

        // Members stats
        $totalMembers = $this->conn->query("SELECT COUNT(*) FROM members")->fetchColumn();
        $activeMembers = $this->conn->query("SELECT COUNT(*) FROM members WHERE status = 'active'")->fetchColumn();
        
        // Revenue stats
        $totalRevenue = $this->conn->query("SELECT COALESCE(SUM(amount), 0) FROM member_quotas WHERE status = 'paid'")->fetchColumn();
        $monthRevenue = $this->conn->query("SELECT COALESCE(SUM(amount), 0) FROM member_quotas WHERE status = 'paid' AND MONTH(paid_at) = MONTH(CURRENT_DATE()) AND YEAR(paid_at) = YEAR(CURRENT_DATE())")->fetchColumn();
        
        // Products
        $totalProducts = $this->conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
        
        // Games
        $totalGames = $this->conn->query("SELECT COUNT(*) FROM games")->fetchColumn();
        $upcomingGames = $this->conn->query("SELECT COUNT(*) FROM games WHERE date_time >= CURRENT_DATE()")->fetchColumn();
        
        // Players
        $totalPlayers = $this->conn->query("SELECT COUNT(*) FROM players")->fetchColumn();
        
        // Admins
        $totalAdmins = $this->conn->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
        
        // Pending quotas
        $pendingQuotas = $this->conn->query("SELECT COUNT(*) FROM member_quotas WHERE status = 'pending'")->fetchColumn();
        $pendingValue = $this->conn->query("SELECT COALESCE(SUM(amount), 0) FROM member_quotas WHERE status = 'pending'")->fetchColumn();
        
        $html = $this->pdfHeader('Relatório Geral Executivo', 'Resumo completo do Clube');
        
        $html .= "
            <div class='section'>
                <h3 class='section-title'>📊 Indicadores Principais</h3>
                <table>
                    <tr>
                        <td style='width:50%; padding:20px; background:#f0fdf4; border-radius:10px;'>
                            <div style='font-size:10px; color:#166534; text-transform:uppercase;'>Total de Sócios</div>
                            <div style='font-size:28px; font-weight:800; color:#166534;'>{$totalMembers}</div>
                            <div style='font-size:10px; color:#6b7280;'>{$activeMembers} activos</div>
                        </td>
                        <td style='width:50%; padding:20px; background:#fef2f2; border-radius:10px;'>
                            <div style='font-size:10px; color:#991b1b; text-transform:uppercase;'>Receita Total</div>
                            <div style='font-size:28px; font-weight:800; color:#991b1b;'>" . number_format($totalRevenue, 0, ',', '.') . " Kz</div>
                            <div style='font-size:10px; color:#6b7280;'>Este mês: " . number_format($monthRevenue, 0, ',', '.') . " Kz</div>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>👥 Recursos Humanos</h3>
                <div class='stat-box'><div class='value'>{$totalPlayers}</div><div class='label'>Jogadores</div></div>
                <div class='stat-box'><div class='value'>{$totalAdmins}</div><div class='label'>Administradores</div></div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>⚽ Desporto</h3>
                <div class='stat-box'><div class='value'>{$totalGames}</div><div class='label'>Jogos</div></div>
                <div class='stat-box'><div class='value'>{$upcomingGames}</div><div class='label'>Próximos Jogos</div></div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>🛒 Loja</h3>
                <div class='stat-box'><div class='value'>{$totalProducts}</div><div class='label'>Produtos</div></div>
            </div>
            
            <div class='section'>
                <h3 class='section-title'>💰 Quotas Pendentes</h3>
                <div class='stat-box'><div class='value'>{$pendingQuotas}</div><div class='label'>Quotas</div></div>
                <div class='stat-box'><div class='value'>" . number_format($pendingValue, 0, ',', '.') . " Kz</div><div class='label'>Valor Total</div></div>
            </div>
        ";
        
        $html .= $this->pdfFooter();
        echo $html;
    }

    /**
     * Check authentication
     */
    private function checkAuth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            exit;
        }
        return true;
    }
}
