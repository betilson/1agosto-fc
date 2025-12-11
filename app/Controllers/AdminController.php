<?php

namespace App\Controllers;

use App\Core\Controller;

class AdminController extends Controller
{
    public function view($view, $params = [])
    {
        foreach ($params as $key => $value) {
            $$key = $value;
        }

        ob_start();
        include_once __DIR__ . "/../Views/$view.php";
        $content = ob_get_clean();

        include_once __DIR__ . "/../Views/admin/layout.php";
    }

    /**
     * Check if user has permission
     */
    protected function hasPermission($permission)
    {
        // Super Admin (ID 1) or full access role might bypass
        // For now, check session
        if (!isset($_SESSION['user_permissions'])) {
            return false;
        }
        
        // Check for specific permission or 'all'/'users_manage' (Super Admin)
        $perms = $_SESSION['user_permissions'];
        return in_array($permission, $perms) || in_array('users_manage', $perms);
    }
    
    /**
     * Ensure user is authenticated as admin
     */
    protected function checkAdminAuth()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            exit;
        }
        
        // Ensure only admin users can access admin area
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            $this->redirect('/member/dashboard');
            exit;
        }
        
        return true;
    }
    
    public function index()
    {
        $this->checkAdminAuth();

        $db = new \App\Core\Database();
        $conn = $db->connect();

        // Total Sócios
        $stmt = $conn->query("SELECT COUNT(*) as total FROM members");
        $totalMembers = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;

        // Receita Mensal (pagamentos deste mês)
        $currentMonth = date('Y-m');
        $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'completed' AND DATE_FORMAT(payment_date, '%Y-%m') = :month");
        $stmt->execute([':month' => $currentMonth]);
        $monthlyRevenue = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;

        // Mês passado para comparação
        $lastMonth = date('Y-m', strtotime('-1 month'));
        $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'completed' AND DATE_FORMAT(payment_date, '%Y-%m') = :month");
        $stmt->execute([':month' => $lastMonth]);
        $lastMonthRevenue = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;
        $revenueGrowth = $lastMonthRevenue > 0 ? round((($monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : 0;

        // Vendas Loja (este mês)
        try {
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE DATE_FORMAT(created_at, '%Y-%m') = :month");
            $stmt->execute([':month' => $currentMonth]);
            $shopSales = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;
        } catch (\Exception $e) {
            $shopSales = 0;
        }

        // Próximos Jogos
        $stmt = $conn->query("SELECT COUNT(*) as total FROM games WHERE date_time >= NOW()");
        $upcomingGames = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;

        // Novos sócios este mês vs mês passado
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM members m JOIN users u ON m.user_id = u.id WHERE DATE_FORMAT(u.created_at, '%Y-%m') = :month");
        $stmt->execute([':month' => $currentMonth]);
        $newMembersThisMonth = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;

        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM members m JOIN users u ON m.user_id = u.id WHERE DATE_FORMAT(u.created_at, '%Y-%m') = :month");
        $stmt->execute([':month' => $lastMonth]);
        $newMembersLastMonth = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;
        $memberGrowth = $newMembersLastMonth > 0 ? round((($newMembersThisMonth - $newMembersLastMonth) / $newMembersLastMonth) * 100, 1) : 0;

        // Últimos sócios registados
        $stmt = $conn->query("
            SELECT m.*, u.name, u.email, u.created_at 
            FROM members m 
            JOIN users u ON m.user_id = u.id 
            ORDER BY u.created_at DESC 
            LIMIT 5
        ");
        $recentMembers = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/dashboard', [
            'totalMembers' => $totalMembers,
            'monthlyRevenue' => $monthlyRevenue,
            'revenueGrowth' => $revenueGrowth,
            'shopSales' => $shopSales,
            'upcomingGames' => $upcomingGames,
            'memberGrowth' => $memberGrowth,
            'recentMembers' => $recentMembers
        ]);
    }

    public function games()
    {
        $gameModel = new \App\Models\Game();
        $games = $gameModel->readAll();
        $this->view('admin/games/index', ['games' => $games]);
    }

    public function createGame()
    {
        $this->view('admin/games/create');
    }

    public function storeGame()
    {
        $game = new \App\Models\Game();
        $game->sport_category = $_POST['sport_category'];
        $game->opponent = $_POST['opponent'];
        $game->date_time = $_POST['date_time'];
        $game->location = $_POST['location'];
        $game->description = $_POST['description'];
        $game->is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $game->score_home = isset($_POST['score_home']) && $_POST['score_home'] !== '' ? $_POST['score_home'] : null;
        $game->score_away = isset($_POST['score_away']) && $_POST['score_away'] !== '' ? $_POST['score_away'] : null;

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/assets/img/';
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'game_' . time() . '.' . $extension;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $game->image_url = $filename;
            } else {
                $game->image_url = 'default_game.jpg';
            }
        } else {
            $game->image_url = 'default_game.jpg';
        }

        if ($game->create()) {
            $this->redirect('/admin/games');
        } else {
            echo "Error creating game";
        }
    }

    public function editGame($id)
    {
        $gameModel = new \App\Models\Game();
        $gameModel->id = $id;
        $game = $gameModel->readSingle();
        
        if (!$game) {
            $this->redirect('/admin/games');
            return;
        }

        $this->view('admin/games/edit', ['game' => $game]);
    }

    public function updateGame($id)
    {
        $game = new \App\Models\Game();
        $game->id = $id;
        $current = $game->readSingle(); // Get current data to preserve image if not updated

        $game->sport_category = $_POST['sport_category'];
        $game->opponent = $_POST['opponent'];
        $game->date_time = $_POST['date_time'];
        $game->location = $_POST['location'];
        $game->description = $_POST['description'];
        $game->is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $game->score_home = isset($_POST['score_home']) && $_POST['score_home'] !== '' ? $_POST['score_home'] : null;
        $game->score_away = isset($_POST['score_away']) && $_POST['score_away'] !== '' ? $_POST['score_away'] : null;

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/assets/img/';
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'game_' . time() . '.' . $extension;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $game->image_url = $filename;
            } else {
                $game->image_url = $current['image_url'];
            }
        } else {
            $game->image_url = $current['image_url']; // Keep existing image
        }

        if ($game->update()) {
            $this->redirect('/admin/games');
        } else {
            echo "Error updating game";
        }
    }

    public function deleteGame($id)
    {
        $game = new \App\Models\Game();
        $game->id = $id;
        
        if ($game->delete()) {
            $this->redirect('/admin/games');
        } else {
            echo "Error deleting game";
        }
    }

    public function updateScore($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $gameModel = new \App\Models\Game();
            $gameModel->id = $id;
            $game = $gameModel->readSingle(); // Get existing data

            if (!$game) {
                $this->redirect('/admin/games?error=game_not_found');
                return;
            }

            // Update scores only
            $gameModel->sport_category = $game['sport_category'];
            $gameModel->opponent = $game['opponent'];
            $gameModel->date_time = $game['date_time'];
            $gameModel->location = $game['location'];
            $gameModel->image_url = $game['image_url'];
            $gameModel->description = $game['description'];
            $gameModel->is_featured = $game['is_featured'];
            
            $gameModel->score_home = isset($_POST['score_home']) && $_POST['score_home'] !== '' ? $_POST['score_home'] : null;
            $gameModel->score_away = isset($_POST['score_away']) && $_POST['score_away'] !== '' ? $_POST['score_away'] : null;

            if ($gameModel->update()) {
                $this->redirect('/admin/games?success=score_updated');
            } else {
                $this->redirect('/admin/games?error=update_failed');
            }
        }
    }

    public function news()
    {
        $category = $_GET['category'] ?? null;
        $newsModel = new \App\Models\News();
        $news = $newsModel->readAll($category);
        $this->view('admin/news/index', ['news' => $news, 'category' => $category]);
    }

    public function createNews()
    {
        $category = $_GET['category'] ?? null;
        $this->view('admin/news/create', ['category' => $category]);
    }

    public function storeNews()
    {
        $news = new \App\Models\News();
        $news->title = $_POST['title'];
        $news->category = $_POST['category'];
        $news->content = $_POST['content'];
        
        // Handle Featured Image
        $news->image_url = ''; // Default
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/assets/img/news/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $extension = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
            $filename = 'news_' . time() . '_' . uniqid() . '.' . $extension;
            
            if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $uploadDir . $filename)) {
                $news->image_url = 'assets/img/news/' . $filename;
            }
        }

        // Handle Gallery
        $galleryPaths = [];
        if (isset($_FILES['gallery_images'])) {
            $uploadDir = __DIR__ . '/../../public/assets/img/news/gallery/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $files = $_FILES['gallery_images'];
            $count = count($files['name']);

            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                    $filename = 'gallery_' . time() . '_' . uniqid() . '_' . $i . '.' . $extension;
                    
                    if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {
                        $galleryPaths[] = 'assets/img/news/gallery/' . $filename;
                    }
                }
            }
        }
        $news->gallery = json_encode($galleryPaths);

        if ($news->create()) {
            $this->redirect('/admin/news');
        } else {
            echo "Error creating news";
        }
    }

    public function members()
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("
            SELECT m.*, u.name, u.email, u.is_blocked
            FROM members m 
            JOIN users u ON m.user_id = u.id 
            ORDER BY m.id DESC
        ");
        $stmt->execute();
        $members = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Fetch banks for filter
        $banksStmt = $conn->query("SELECT id, name, abbreviation FROM banks WHERE is_active = 1 ORDER BY name");
        $banks = $banksStmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/members', ['members' => $members, 'banks' => $banks]);
    }

    public function toggleMemberBlock($id)
    {
        // I need to look up member to get user_id
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT user_id FROM members WHERE id = ?");
        $stmt->execute([$id]);
        $memberData = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($memberData) {
            $userModel = new \App\Models\User();
            $user = $userModel->findById($memberData['user_id']);
            
            if ($user) {
                // Toggle status (1 -> 0, 0 -> 1)
                $newStatus = $user['is_blocked'] ? 0 : 1;
                $userModel->toggleBlock($user['id'], $newStatus);
            }
        }
        
        $this->redirect('/admin/members');
    }

    public function payments()
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();

        // Get all paid quotas (includes admin approved and bank deductions)
        try {
            $stmt = $conn->query("
                SELECT mq.id, mq.member_id, mq.amount, mq.status, mq.month, mq.year,
                       mq.due_date,
                       COALESCE(mq.paid_at, mq.due_date) as payment_date,
                       COALESCE(mq.payment_method, 
                           CASE 
                               WHEN m.bank_deduction = 1 THEN 'Desconto Bancário'
                               ELSE 'Pagamento Direto'
                           END
                       ) as payment_method,
                       q.name as quota_name, q.category as quota_category,
                       m.card_number, m.bank_deduction, m.category as member_category,
                       u.name as member_name, u.email as member_email,
                       b.name as bank_name
                FROM member_quotas mq
                LEFT JOIN quotas q ON mq.quota_id = q.id
                LEFT JOIN members m ON mq.member_id = m.id
                LEFT JOIN users u ON m.user_id = u.id
                LEFT JOIN banks b ON m.bank_id = b.id
                WHERE mq.status = 'paid'
                ORDER BY COALESCE(mq.paid_at, mq.due_date, mq.created_at) DESC
                LIMIT 100
            ");
        } catch (\Exception $e) {
            // Fallback query without optional columns
            $stmt = $conn->query("
                SELECT mq.id, mq.member_id, mq.amount, mq.status, mq.month, mq.year,
                       mq.due_date,
                       mq.due_date as payment_date,
                       IF(m.bank_deduction = 1, 'Desconto Bancário', 'Pagamento Direto') as payment_method,
                       q.name as quota_name,
                       m.card_number, m.bank_deduction,
                       u.name as member_name, u.email as member_email,
                       b.name as bank_name
                FROM member_quotas mq
                LEFT JOIN quotas q ON mq.quota_id = q.id
                LEFT JOIN members m ON mq.member_id = m.id
                LEFT JOIN users u ON m.user_id = u.id
                LEFT JOIN banks b ON m.bank_id = b.id
                WHERE mq.status = 'paid'
                ORDER BY mq.id DESC
                LIMIT 100
            ");
        }
        $payments = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Get payment stats
        $currentMonth = date('F'); // English month name (January, February, etc)
        $currentYear = date('Y');
        
        // Total paid this month - match by month name and year
        $stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM member_quotas WHERE status = 'paid' AND month = ? AND year = ?");
        $stmt->execute([$currentMonth, $currentYear]);
        $monthlyTotal = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];

        // Total pending quotas
        $stmt = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM member_quotas WHERE status = 'pending'");
        $pendingTotal = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
        
        // Total paid (for "Total Pagamentos" card)
        $stmt = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM member_quotas WHERE status = 'paid'");
        $paidTotal = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];

        // Count by status
        $stmt = $conn->query("SELECT status, COUNT(*) as count FROM member_quotas GROUP BY status");
        $statusCounts = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $statusCounts[$row['status']] = $row['count'];
        }

        $this->view('admin/payments/index', [
            'payments' => $payments,
            'monthlyTotal' => $monthlyTotal,
            'pendingTotal' => $pendingTotal,
            'paidTotal' => $paidTotal,
            'statusCounts' => $statusCounts
        ]);
    }

    public function quotas()
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT * FROM quotas ORDER BY category, card_type");
        $stmt->execute();
        $quotas = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/quotas/index', ['quotas' => $quotas]);
    }

    public function createQuota()
    {
        $this->checkAdminAuth();
        $this->view('admin/quotas/create');
    }

    public function storeQuota()
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("INSERT INTO quotas (name, card_type, amount, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['card_type'],
            $_POST['amount'],
            $_POST['description'] ?? ''
        ]);

        $this->redirect('/admin/quotas');
    }

    public function editQuota($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT * FROM quotas WHERE id = ?");
        $stmt->execute([$id]);
        $quota = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$quota) {
            $this->redirect('/admin/quotas');
            return;
        }

        $this->view('admin/quotas/edit', ['quota' => $quota]);
    }

    public function updateQuota($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("UPDATE quotas SET name = ?, card_type = ?, amount = ?, description = ? WHERE id = ?");
        $stmt->execute([
            $_POST['name'],
            $_POST['card_type'],
            $_POST['amount'],
            $_POST['description'] ?? '',
            $id
        ]);

        $this->redirect('/admin/quotas');
    }

    public function deleteQuota($id)
    {
        try {
            $db = new \App\Core\Database();
            $conn = $db->connect();

            // First check if quota is assigned to any members
            $checkStmt = $conn->prepare("SELECT COUNT(*) FROM member_quotas WHERE quota_id = ?");
            $checkStmt->execute([$id]);
            $assignedCount = $checkStmt->fetchColumn();
            
            if ($assignedCount > 0) {
                // If quota is assigned, delete assignments first
                $deleteAssignments = $conn->prepare("DELETE FROM member_quotas WHERE quota_id = ?");
                $deleteAssignments->execute([$id]);
            }

            $stmt = $conn->prepare("DELETE FROM quotas WHERE id = ?");
            $stmt->execute([$id]);

            header("Location: " . url('admin/quotas'));
            exit;
        } catch (\Exception $e) {
            error_log("Error deleting quota: " . $e->getMessage());
            $_SESSION['error'] = 'Erro ao eliminar quota: ' . $e->getMessage();
            header("Location: " . url('admin/quotas'));
            exit;
        }
    }

    public function assignQuota()
    {
        header('Content-Type: application/json');
        
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $memberId = $_POST['member_id'];
        $quotaId = $_POST['quota_id'];
        $month = $_POST['month'];
        $year = $_POST['year'];

        // Get quota info
        $stmt = $conn->prepare("SELECT * FROM quotas WHERE id = ?");
        $stmt->execute([$quotaId]);
        $quota = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$quota) {
            echo json_encode(['success' => false, 'message' => 'Cota não encontrada']);
            return;
        }

        try {
            // Check if this exact quota already exists for this member/month/year
            $stmt = $conn->prepare("SELECT id FROM member_quotas WHERE member_id = ? AND quota_id = ? AND month = ? AND year = ?");
            $stmt->execute([$memberId, $quotaId, $month, $year]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => "Esta cota ({$quota['name']}) já foi atribuída para {$month}/{$year}. Escolha um período diferente."]);
                return;
            }

            // Insert member quota
            $stmt = $conn->prepare("INSERT INTO member_quotas (member_id, quota_id, month, year, amount, due_date, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            
            // Calculate due date - convert month to number if needed
            $monthNum = $month;
            $monthNames = ['Janeiro'=>1,'Fevereiro'=>2,'Março'=>3,'Abril'=>4,'Maio'=>5,'Junho'=>6,
                          'Julho'=>7,'Agosto'=>8,'Setembro'=>9,'Outubro'=>10,'Novembro'=>11,'Dezembro'=>12];
            if (isset($monthNames[$month])) {
                $monthNum = $monthNames[$month];
            } elseif (!is_numeric($month)) {
                // Try English month names
                $monthNum = date('n', strtotime("1 $month $year"));
            }
            $dueDate = date('Y-m-t', strtotime("$year-$monthNum-01")); // 't' gives last day of month
            
            $stmt->execute([$memberId, $quotaId, $month, $year, $quota['amount'], $dueDate]);
            
            // Get member's user_id for notifications
            $userStmt = $conn->prepare("SELECT user_id FROM members WHERE id = ?");
            $userStmt->execute([$memberId]);
            $memberData = $userStmt->fetch(\PDO::FETCH_ASSOC);
            $userId = $memberData['user_id'] ?? null;
            
            // Create notification for dashboard (use user_id, not member_id)
            $formattedAmount = number_format($quota['amount'], 0, ',', '.');
            $notificationTitle = "Nova Cota Pendente";
            $notificationMessage = "Foi-lhe atribuída uma cota de {$quota['name']} no valor de {$formattedAmount} Kz para {$month} {$year}. Data limite: " . date('d/m/Y', strtotime($dueDate));
            
            if ($userId) {
                try {
                    $stmt = $conn->prepare("INSERT INTO notifications (user_id, title, message, is_read) VALUES (?, ?, ?, 0)");
                    $stmt->execute([$userId, $notificationTitle, $notificationMessage]);
                } catch (\Exception $notifError) {
                    // Notification insert may fail, but quota was saved successfully
                    error_log("Notification error: " . $notifError->getMessage());
                }
            }
            
            $smsStatus = null;
            // Send SMS if requested
            if (isset($_POST['send_sms']) && $_POST['send_sms'] == '1') {
                // Get member phone
                $stmt = $conn->prepare("SELECT m.phone, u.name FROM members m JOIN users u ON m.user_id = u.id WHERE m.id = ?");
                $stmt->execute([$memberId]);
                $memberInfo = $stmt->fetch(\PDO::FETCH_ASSOC);

                if ($memberInfo && !empty($memberInfo['phone'])) {
                    try {
                        require_once __DIR__ . '/../Core/SMS.php';
                        $sms = new \App\Core\SMS();
                        $smsMessage = "1AGOSTO: Ola {$memberInfo['name']}, cota de {$month}/{$year} ({$formattedAmount} Kz) atribuida. Regularize para manter os beneficios.";
                        $smsResult = $sms->send($memberInfo['phone'], $smsMessage);
                        
                        if (!$smsResult['success']) {
                            $smsStatus = "SMS falhou: " . ($smsResult['error'] ?? 'Erro desconhecido');
                        }
                    } catch (\Exception $smsError) {
                        $smsStatus = "SMS erro: " . $smsError->getMessage();
                        error_log("SMS error: " . $smsError->getMessage());
                    }
                } else {
                    $smsStatus = "Sócio sem telefone cadastrado";
                }
            }

            $successMsg = 'Cota atribuída com sucesso';
            if ($smsStatus) {
                // Determine if we should warn about SMS failure but success assignment
                $successMsg .= ". " . $smsStatus;
            }

            echo json_encode(['success' => true, 'message' => $successMsg]);
        } catch (\PDOException $e) {
            error_log("Quota assignment PDO error: " . $e->getMessage() . " | Code: " . $e->getCode());
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                echo json_encode(['success' => false, 'message' => 'Este mês já foi atribuído a este sócio']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erro ao atribuir cota: ' . $e->getMessage()]);
            }
        }
    }

    public function sendQuotaReminder()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método inválido']);
            return;
        }

        $quotaId = $_POST['quota_id'] ?? null;
        if (!$quotaId) {
            echo json_encode(['success' => false, 'message' => 'ID da cota não fornecido']);
            return;
        }

        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            // Get Quota and Member info
            $stmt = $conn->prepare("
                SELECT mq.*, m.phone, u.name, q.name as quota_name, q.category 
                FROM member_quotas mq
                JOIN members m ON mq.member_id = m.id
                JOIN users u ON m.user_id = u.id
                JOIN quotas q ON mq.quota_id = q.id
                WHERE mq.id = ?
            ");
            $stmt->execute([$quotaId]);
            $info = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$info) {
                echo json_encode(['success' => false, 'message' => 'Cota não encontrada']);
                return;
            }

            if (empty($info['phone'])) {
                echo json_encode(['success' => false, 'message' => 'Sócio sem telefone cadastrado']);
                return;
            }

            // Prepare SMS
            $amount = number_format($info['amount'], 0, ',', '.');
            $date = date('d/m/Y', strtotime($info['due_date']));
            $message = "1AGOSTO: Ola {$info['name']}. Lembramos a cota {$info['quota_name']} ({$info['month']}/{$info['year']}) de {$amount} Kz. Vencimento: {$date}.";

            // Send SMS
            require_once __DIR__ . '/../Core/SMS.php';
            $sms = new \App\Core\SMS();
            $result = $sms->send($info['phone'], $message);

            // Normalizar resposta para o frontend (que espera 'message' e não 'error')
            if (!$result['success'] && isset($result['error'])) {
                $result['message'] = $result['error'];
            } elseif ($result['success']) {
                $result['message'] = 'SMS enviado com sucesso';
            }

            echo json_encode($result);

        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro de base de dados: ' . $e->getMessage()]);
        }
    }
    
    public function memberQuotas($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        // Get member info
        $stmt = $conn->prepare("SELECT m.*, u.name, u.email FROM members m JOIN users u ON m.user_id = u.id WHERE m.id = ?");
        $stmt->execute([$id]);
        $member = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Get member's quotas
        $stmt = $conn->prepare("
            SELECT mq.*, q.name as quota_name, q.category, q.card_type 
            FROM member_quotas mq 
            JOIN quotas q ON mq.quota_id = q.id 
            WHERE mq.member_id = ? 
            ORDER BY mq.year DESC, FIELD(mq.month, 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro') DESC
        ");
        $stmt->execute([$id]);
        $memberQuotas = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Get all quotas for assignment
        $stmt = $conn->prepare("SELECT * FROM quotas WHERE is_active = 1 ORDER BY category");
        $stmt->execute();
        $quotas = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/member_quotas', [
            'member' => $member,
            'memberQuotas' => $memberQuotas,
            'quotas' => $quotas
        ]);
    }

    public function storeMember()
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'] ?? '';
        $category = $_POST['category'];
        $cardType = $_POST['card_type'];
        
        $bi = $_POST['bi'] ?? null;
        $nip = $_POST['nip'] ?? null;
        $militaryRank = $_POST['military_rank'] ?? null;
        $unit = $_POST['unit'] ?? null;
        
        // Default password: 123456
        $password = password_hash('123456', PASSWORD_DEFAULT);

        try {
            // Start transaction
            $conn->beginTransaction();

            // Create user
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'member')");
            $stmt->execute([$name, $email, $password]);
            $userId = $conn->lastInsertId();

            // Generate card number
            $year = date('Y');
            $cardNumber = "1AGOSTO-{$year}-" . str_pad($userId, 5, '0', STR_PAD_LEFT);

            // Create member
            $stmt = $conn->prepare("INSERT INTO members (user_id, category, card_type, card_number, phone, bi, nip, military_rank, unit, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$userId, $category, $cardType, $cardNumber, $phone, $bi, $nip, $militaryRank, $unit]);

            $conn->commit();
            
            $this->redirect('/admin/members');
        } catch (\PDOException $e) {
            $conn->rollBack();
            error_log("Error creating member: " . $e->getMessage());
            // If email already exists
            if ($e->getCode() == 23000) {
                echo "<script>alert('Este email já está registrado!'); window.history.back();</script>";
            } else {
                echo "<script>alert('Erro ao criar sócio: " . $e->getMessage() . "'); window.history.back();</script>";
            }
        }
    }

    public function editMember($id)
    {
        $this->checkAdminAuth();
        
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("
            SELECT m.*, u.name, u.email 
            FROM members m 
            JOIN users u ON m.user_id = u.id 
            WHERE m.id = ?
        ");
        $stmt->execute([$id]);
        $member = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$member) {
            $_SESSION['error'] = 'Membro não encontrado.';
            header("Location: " . url('admin/members'));
            exit;
        }

        // Fetch banks for dropdown
        $banksStmt = $conn->query("SELECT id, name, abbreviation FROM banks WHERE is_active = 1 ORDER BY name");
        $banks = $banksStmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/members/edit', ['member' => $member, 'banks' => $banks]);
    }

    public function updateMember($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'] ?? '';
        $category = $_POST['category'];
        $cardType = $_POST['card_type'];
        
        $bi = $_POST['bi'] ?? null;
        $nip = $_POST['nip'] ?? null;
        $militaryRank = $_POST['military_rank'] ?? null;
        $unit = $_POST['unit'] ?? null;

        try {
            // Start transaction
            $conn->beginTransaction();

            // Get user_id
            $stmt = $conn->prepare("SELECT user_id FROM members WHERE id = ?");
            $stmt->execute([$id]);
            $member = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$member) {
                throw new \Exception("Member not found");
            }

            // Update user
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $stmt->execute([$name, $email, $member['user_id']]);

            // Update member
            $stmt = $conn->prepare("
                UPDATE members 
                SET category = ?, card_type = ?, phone = ?, bi = ?, nip = ?, military_rank = ?, unit = ? 
                WHERE id = ?
            ");
            $stmt->execute([$category, $cardType, $phone, $bi, $nip, $militaryRank, $unit, $id]);

            $conn->commit();
            
            $_SESSION['success'] = "Sócio atualizado com sucesso!";
            header("Location: " . url('admin/members'));
            exit;
        } catch (\PDOException $e) {
            $conn->rollBack();
            error_log("Error updating member: " . $e->getMessage());
            $_SESSION['error'] = "Erro ao atualizar sócio: " . $e->getMessage();
            header("Location: " . url('admin/members/edit/' . $id));
            exit;
        }
    }

    /**
     * Reset member password to default and send notification
     */
    public function resetMemberPassword()
    {
        $this->checkAdminAuth();
        
        $memberId = $_POST['member_id'] ?? null;
        
        if (!$memberId) {
            $_SESSION['error'] = "ID do membro não fornecido.";
            header("Location: " . url('admin/members'));
            exit;
        }
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        try {
            // Get member's user_id
            $stmt = $conn->prepare("SELECT user_id FROM members WHERE id = ?");
            $stmt->execute([$memberId]);
            $member = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$member) {
                $_SESSION['error'] = "Membro não encontrado.";
                header("Location: " . url('admin/members'));
                exit;
            }
            
            $userId = $member['user_id'];
            $defaultPassword = '123456';
            $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
            
            // Update password
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $userId]);
            
            // Create notification for member (using memberId due to FK constraint)
            $title = "Senha Redefinida";
            $message = "Sua senha foi redefinida pelo administrador. A nova senha temporária é: {$defaultPassword}. Por favor, altere sua senha no próximo acesso por motivos de segurança.";
            
            $stmt = $conn->prepare("INSERT INTO notifications (user_id, title, message, type, created_at, is_read) VALUES (?, ?, ?, 'security', NOW(), 0)");
            $stmt->execute([$memberId, $title, $message]);
            
            $_SESSION['success'] = "Senha redefinida com sucesso! O sócio foi notificado.";
            header("Location: " . url('admin/members/edit/' . $memberId));
            exit;
            
        } catch (\Exception $e) {
            error_log("Error resetting password: " . $e->getMessage());
            $_SESSION['error'] = "Erro ao redefinir senha: " . $e->getMessage();
            header("Location: " . url('admin/members/edit/' . $memberId));
            exit;
        }
    }

    public function deleteMember($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            // Get user_id from member
            $stmt = $conn->prepare("SELECT user_id FROM members WHERE id = ?");
            $stmt->execute([$id]);
            $member = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($member) {
                // Delete user (cascade will delete member due to foreign key)
                $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$member['user_id']]);
            }

            $this->redirect('/admin/members');
        } catch (\PDOException $e) {
            error_log("Error deleting member: " . $e->getMessage());
            $this->redirect('/admin/members');
        }
    }

    public function shop()
    {
        $productModel = new \App\Models\Product();
        $products = $productModel->readAll();
        $this->view('admin/shop', ['products' => $products]);
    }

    public function createProduct()
    {
        $this->view('admin/shop_form');
    }

    public function storeProduct()
    {
        $product = new \App\Models\Product();
        $product->name = $_POST['name'];
        $product->category = $_POST['category'];
        $product->price = $_POST['price'];
        $product->old_price = !empty($_POST['old_price']) ? $_POST['old_price'] : null;
        $product->stock = $_POST['stock'];
        $product->description = $_POST['description'];
        $product->badge = $_POST['badge'] ?? null;
        $product->badge_color = $_POST['badge_color'] ?? null;
        
        // Default JSON fields
        $product->features = [];
        $product->sizes = [];
        $product->colors = [];
        $product->images = [];

        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../assets/img/products/';
            
            // Ensure directory exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'product_' . time() . '.' . $extension;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $product->image = 'products/' . $filename;
                // Add to images array as well
                $product->images[] = 'products/' . $filename;
            } else {
                $product->image = 'default_product.png'; // Fallback
            }
        } else {
            $product->image = 'default_product.png';
        }

        if ($product->create()) {
            $this->redirect('/admin/shop');
        } else {
            echo "Erro ao criar produto.";
        }
    }

    public function editProduct($id)
    {
        $productModel = new \App\Models\Product();
        $product = $productModel->find($id);
        
        if (!$product) {
            $this->redirect('/admin/shop');
            return;
        }

        $this->view('admin/shop_form', ['product' => $product]);
    }

    public function updateProduct($id)
    {
        $productModel = new \App\Models\Product();
        $existing = $productModel->find($id);

        if (!$existing) {
            $this->redirect('/admin/shop');
            return;
        }

        $productModel->id = $id;
        $productModel->name = $_POST['name'];
        $productModel->category = $_POST['category'];
        $productModel->price = $_POST['price'];
        $productModel->old_price = !empty($_POST['old_price']) ? $_POST['old_price'] : null;
        $productModel->stock = $_POST['stock'];
        $productModel->description = $_POST['description'];
        $productModel->badge = $_POST['badge'] ?? null;
        $productModel->badge_color = $_POST['badge_color'] ?? null;

        // Preserve existing JSON fields
        $productModel->features = $existing['features'] ?? [];
        $productModel->sizes = $existing['sizes'] ?? [];
        $productModel->colors = $existing['colors'] ?? [];
        
        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../assets/img/products/';
            
            // Ensure directory exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'product_' . time() . '.' . $extension;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $productModel->image = 'products/' . $filename;
                $productModel->images = ['products/' . $filename];
            }
        } else {
            // Keep old image
            $productModel->image = $existing['image'];
            $productModel->images = $existing['images'];
        }

        if ($productModel->update()) {
            $this->redirect('/admin/shop');
        } else {
            echo "Erro ao atualizar produto.";
        }
    }

    public function deleteProduct($id)
    {
        $productModel = new \App\Models\Product();
        $productModel->id = $id;
        
        if ($productModel->delete()) {
            $this->redirect('/admin/shop');
        } else {
            echo "Erro ao eliminar produto.";
        }
    }

    public function featured()
    {
        $gameModel = new \App\Models\Game();
        $games = $gameModel->readAll();
        $this->view('admin/featured', ['games' => $games]);
    }

    public function toggleFeatured($id)
    {
        $gameModel = new \App\Models\Game();
        $gameModel->id = $id;
        $game = $gameModel->readSingle();

        if ($game) {
            // Toggle status
            $newStatus = $game['is_featured'] ? 0 : 1;
            
            // We need a method to just update the featured status or use update()
            // Since update() expects POST data, we might need to simulate it or add a specific method to model.
            // For now, let's use a direct query in controller or add method to model.
            // Adding direct query here for simplicity as Model update() is tied to POST.
            
            $db = new \App\Core\Database();
            $conn = $db->connect();
            $stmt = $conn->prepare("UPDATE games SET is_featured = ? WHERE id = ?");
            $stmt->execute([$newStatus, $id]);
        }

        $this->redirect('/admin/featured');
    }

    /**
     * Messages page
     */
    public function messages()
    {
        session_start();
        $this->view('admin/messages/index');
    }

    /**
     * Get messages list (AJAX)
     */
    public function getMessagesList()
    {
        session_start();
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $adminId = $_SESSION['user_id'];
        $db = new \App\Core\Database();
        $conn = $db->connect();

        // Get all conversations where admin is involved
        $stmt = $conn->prepare("
            SELECT m.*, u.name as member_name,
                   (SELECT COUNT(*) FROM messages m2 WHERE m2.conversation_id = COALESCE(m.conversation_id, m.id) AND m2.receiver_id = :admin_id AND m2.is_read = 0) as unread_count
            FROM messages m
            JOIN users u ON u.id = CASE WHEN m.sender_id = :admin_id THEN m.receiver_id ELSE m.sender_id END
            WHERE (m.sender_id = :admin_id OR m.receiver_id = :admin_id)
            AND m.id = (
                SELECT MAX(m3.id) FROM messages m3 
                WHERE COALESCE(m3.conversation_id, m3.id) = COALESCE(m.conversation_id, m.id)
            )
            ORDER BY m.created_at DESC
        ");
        $stmt->execute([':admin_id' => $adminId]);
        $messages = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        echo json_encode(['success' => true, 'messages' => $messages, 'adminId' => $adminId]);
    }

    /**
     * Get conversation messages (AJAX)
     */
    public function getConversation($id)
    {
        session_start();
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $adminId = $_SESSION['user_id'];
        $db = new \App\Core\Database();
        $conn = $db->connect();

        // Get all messages in conversation
        $stmt = $conn->prepare("
            SELECT m.*, u.name as sender_name 
            FROM messages m 
            JOIN users u ON m.sender_id = u.id 
            WHERE (m.id = :id OR m.conversation_id = :id) 
            AND (m.sender_id = :admin_id OR m.receiver_id = :admin_id)
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([
            ':id' => $id,
            ':admin_id' => $adminId
        ]);
        $messages = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Get member info
        $memberName = '';
        if (!empty($messages)) {
            $firstMsg = $messages[0];
            $memberId = ($firstMsg['sender_id'] == $adminId) ? $firstMsg['receiver_id'] : $firstMsg['sender_id'];
            $stmt = $conn->prepare("SELECT name FROM users WHERE id = :id");
            $stmt->execute([':id' => $memberId]);
            $member = $stmt->fetch(\PDO::FETCH_ASSOC);
            $memberName = $member['name'] ?? 'Membro';
        }

        // Mark messages as read
        $stmt = $conn->prepare("
            UPDATE messages SET is_read = 1 
            WHERE (id = :id OR conversation_id = :id) AND receiver_id = :admin_id
        ");
        $stmt->execute([':id' => $id, ':admin_id' => $adminId]);

        echo json_encode(['success' => true, 'messages' => $messages, 'memberName' => $memberName]);
    }

    /**
     * Reply to message (AJAX)
     */
    public function replyMessage($id)
    {
        session_start();
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $adminId = $_SESSION['user_id'];
        $body = trim($_POST['message'] ?? '');

        if (empty($body)) {
            echo json_encode(['success' => false, 'message' => 'A mensagem não pode estar vazia']);
            return;
        }

        $db = new \App\Core\Database();
        $conn = $db->connect();

        // Get original message
        $stmt = $conn->prepare("SELECT * FROM messages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $originalMessage = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$originalMessage) {
            echo json_encode(['success' => false, 'message' => 'Mensagem original não encontrada']);
            return;
        }

        // Determine receiver (the member)
        $receiverId = ($originalMessage['sender_id'] == $adminId) 
            ? $originalMessage['receiver_id'] 
            : $originalMessage['sender_id'];
        
        $subject = 'Re: ' . preg_replace('/^(Re: )+/', '', $originalMessage['subject']);
        $conversationId = $originalMessage['conversation_id'] ?? $originalMessage['id'];
        
        // Handle file upload
        $attachmentPath = $this->handleMessageAttachment();

        try {
            $stmt = $conn->prepare("
                INSERT INTO messages (parent_id, conversation_id, sender_id, receiver_id, subject, body, attachment, created_at) 
                VALUES (:parent_id, :conversation_id, :sender_id, :receiver_id, :subject, :body, :attachment, NOW())
            ");
            $stmt->execute([
                ':parent_id' => $id,
                ':conversation_id' => $conversationId,
                ':sender_id' => $adminId,
                ':receiver_id' => $receiverId,
                ':subject' => $subject,
                ':body' => $body,
                ':attachment' => $attachmentPath
            ]);

            // Get the new message with sender name
            $newMessageId = $conn->lastInsertId();
            $stmt = $conn->prepare("
                SELECT m.*, u.name as sender_name 
                FROM messages m 
                JOIN users u ON m.sender_id = u.id 
                WHERE m.id = :id
            ");
            $stmt->execute([':id' => $newMessageId]);
            $newMessage = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            // Create notification for member
            $this->createMessageNotification($conn, $receiverId, 'Administrador', $subject, $newMessageId);
            
            // Delete notifications for admin (they replied)
            $this->deleteMessageNotifications($conn, $adminId, $conversationId);

            echo json_encode(['success' => true, 'message' => $newMessage]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao enviar resposta: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Handle message attachment upload
     */
    private function handleMessageAttachment()
    {
        if (!isset($_FILES['attachment']) || $_FILES['attachment']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $uploadDir = __DIR__ . '/../../public/uploads/messages/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES['attachment']['name']));
        $targetPath = $uploadDir . $fileName;
        
        // Check file size (max 10MB)
        if ($_FILES['attachment']['size'] > 10 * 1024 * 1024) {
            return null;
        }
        
        // Check allowed extensions
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt', 'zip'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt)) {
            return null;
        }
        
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetPath)) {
            // Return web-accessible path (without 'public/' prefix)
            return 'uploads/messages/' . $fileName;
        }
        
        return null;
    }
    
    /**
     * Create notification for new message
     */
    private function createMessageNotification($conn, $receiverId, $senderName, $subject, $messageId)
    {
        try {
            $stmt = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type, reference_id, created_at) 
                VALUES (:user_id, :title, :message, 'message', :reference_id, NOW())
            ");
            $stmt->execute([
                ':user_id' => $receiverId,
                ':title' => 'Nova mensagem de ' . $senderName,
                ':message' => 'Assunto: ' . $subject,
                ':reference_id' => $messageId
            ]);
        } catch (\Exception $e) {
            error_log("Notification error: " . $e->getMessage());
        }
    }
    
    /**
     * Delete message notifications after reply
     */
    private function deleteMessageNotifications($conn, $userId, $conversationId)
    {
        try {
            $stmt = $conn->prepare("
                DELETE FROM notifications 
                WHERE user_id = :user_id AND type = 'message' AND reference_id IN (
                    SELECT id FROM messages WHERE conversation_id = :conversation_id OR id = :conversation_id
                )
            ");
            $stmt->execute([
                ':user_id' => $userId,
                ':conversation_id' => $conversationId
            ]);
        } catch (\Exception $e) {
            error_log("Delete notification error: " . $e->getMessage());
        }
    }
    
    /**
     * Get recent notifications for header dropdown (AJAX)
     */
    public function getRecentNotifications()
    {
        session_start();
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $adminId = $_SESSION['user_id'];
        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            // Get recent notifications for admin
            $stmt = $conn->prepare("
                SELECT * FROM notifications 
                WHERE user_id = :admin_id 
                ORDER BY created_at DESC 
                LIMIT 10
            ");
            $stmt->execute([':admin_id' => $adminId]);
            $notifications = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            // Get unread count
            $stmt = $conn->prepare("
                SELECT COUNT(*) as count FROM notifications 
                WHERE user_id = :admin_id AND is_read = 0
            ");
            $stmt->execute([':admin_id' => $adminId]);
            $unreadCount = $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
            
            // Also count unread messages for admin
            $stmt = $conn->prepare("
                SELECT COUNT(*) as count FROM messages 
                WHERE receiver_id = :admin_id AND is_read = 0
            ");
            $stmt->execute([':admin_id' => $adminId]);
            $unreadMessages = $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
            
            echo json_encode([
                'success' => true, 
                'notifications' => $notifications,
                'unreadCount' => $unreadCount + $unreadMessages
            ]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Global search (AJAX)
     */
    public function search()
    {
        session_start();
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $query = trim($_GET['q'] ?? '');
        
        if (strlen($query) < 2) {
            echo json_encode(['success' => false, 'message' => 'Pesquisa muito curta']);
            return;
        }

        $db = new \App\Core\Database();
        $conn = $db->connect();
        $results = [];
        $searchTerm = '%' . $query . '%';

        try {
            // Search members
            $stmt = $conn->prepare("
                SELECT m.id, u.name, u.email, m.card_number 
                FROM members m 
                JOIN users u ON m.user_id = u.id 
                WHERE u.name LIKE :query OR u.email LIKE :query OR m.card_number LIKE :query
                LIMIT 5
            ");
            $stmt->execute([':query' => $searchTerm]);
            $members = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            foreach ($members as $member) {
                $results[] = [
                    'title' => $member['name'],
                    'type' => 'Sócio - ' . $member['card_number'],
                    'url' => url('admin/members/' . $member['id'] . '/quotas'),
                    'icon' => 'fas fa-user'
                ];
            }

            // Search news
            $stmt = $conn->prepare("
                SELECT id, title FROM news 
                WHERE title LIKE :query OR content LIKE :query
                LIMIT 3
            ");
            $stmt->execute([':query' => $searchTerm]);
            $news = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            foreach ($news as $article) {
                $results[] = [
                    'title' => $article['title'],
                    'type' => 'Notícia',
                    'url' => url('admin/news'),
                    'icon' => 'fas fa-newspaper'
                ];
            }

            // Search products
            $stmt = $conn->prepare("
                SELECT id, name, category FROM products 
                WHERE name LIKE :query OR description LIKE :query
                LIMIT 3
            ");
            $stmt->execute([':query' => $searchTerm]);
            $products = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            foreach ($products as $product) {
                $results[] = [
                    'title' => $product['name'],
                    'type' => 'Produto - ' . $product['category'],
                    'url' => url('admin/shop'),
                    'icon' => 'fas fa-shopping-bag'
                ];
            }

            // Search games
            $stmt = $conn->prepare("
                SELECT id, opponent, competition FROM games 
                WHERE opponent LIKE :query OR competition LIKE :query
                LIMIT 3
            ");
            $stmt->execute([':query' => $searchTerm]);
            $games = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            foreach ($games as $game) {
                $results[] = [
                    'title' => '1º de Agosto vs ' . $game['opponent'],
                    'type' => 'Jogo - ' . $game['competition'],
                    'url' => url('admin/games'),
                    'icon' => 'fas fa-futbol'
                ];
            }

            echo json_encode(['success' => true, 'results' => $results]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erro na pesquisa']);
        }
    }

    // Settings page
    public function settings()
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Create settings table if not exists
        $conn->exec("
            CREATE TABLE IF NOT EXISTS settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) NOT NULL UNIQUE,
                setting_value TEXT,
                setting_group VARCHAR(50) DEFAULT 'general',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        
        // Load all settings into key-value array
        $stmt = $conn->query("SELECT setting_key, setting_value FROM settings");
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        
        $this->view('admin/settings/index', ['settings' => $settings]);
    }
    
    /**
     * Helper method to save a setting
     */
    private function saveSetting($conn, $key, $value, $group = 'general')
    {
        $stmt = $conn->prepare("
            INSERT INTO settings (setting_key, setting_value, setting_group) 
            VALUES (:key, :value, :group)
            ON DUPLICATE KEY UPDATE setting_value = :value2, updated_at = NOW()
        ");
        $stmt->execute([
            ':key' => $key,
            ':value' => $value,
            ':group' => $group,
            ':value2' => $value
        ]);
    }

    /**
     * Update general site settings
     */
    public function updateSettings()
    {
        session_start();
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $this->saveSetting($conn, 'site_name', $_POST['site_name'] ?? '', 'general');
        $this->saveSetting($conn, 'site_description', $_POST['site_description'] ?? '', 'general');
        $this->saveSetting($conn, 'contact_email', $_POST['contact_email'] ?? '', 'general');
        $this->saveSetting($conn, 'contact_phone', $_POST['contact_phone'] ?? '', 'general');
        $this->saveSetting($conn, 'address', $_POST['address'] ?? '', 'general');
        
        $_SESSION['settings_success'] = "Configurações do site atualizadas com sucesso!";
        header("Location: " . url('admin/settings'));
        exit;
    }

    /**
     * Update social media settings
     */
    public function updateSocialSettings()
    {
        session_start();
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $this->saveSetting($conn, 'facebook_url', $_POST['facebook_url'] ?? '', 'social');
        $this->saveSetting($conn, 'instagram_url', $_POST['instagram_url'] ?? '', 'social');
        $this->saveSetting($conn, 'twitter_url', $_POST['twitter_url'] ?? '', 'social');
        $this->saveSetting($conn, 'youtube_url', $_POST['youtube_url'] ?? '', 'social');
        
        $_SESSION['settings_success'] = "Redes sociais atualizadas com sucesso!";
        header("Location: " . url('admin/settings'));
        exit;
    }

    /**
     * Update payment settings
     */
    public function updatePaymentSettings()
    {
        session_start();
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $this->saveSetting($conn, 'iban', $_POST['iban'] ?? '', 'payment');
        $this->saveSetting($conn, 'multicaixa_ref', $_POST['multicaixa_ref'] ?? '', 'payment');
        $this->saveSetting($conn, 'payment_phone', $_POST['payment_phone'] ?? '', 'payment');
        
        $_SESSION['settings_success'] = "Configurações de pagamento atualizadas com sucesso!";
        header("Location: " . url('admin/settings'));
        exit;
    }

    /**
     * Update email SMTP settings
     */
    public function updateEmailSettings()
    {
        session_start();
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $this->saveSetting($conn, 'smtp_host', $_POST['smtp_host'] ?? '', 'email');
        $this->saveSetting($conn, 'smtp_port', $_POST['smtp_port'] ?? '587', 'email');
        $this->saveSetting($conn, 'smtp_encryption', $_POST['smtp_encryption'] ?? '', 'email');
        $this->saveSetting($conn, 'smtp_username', $_POST['smtp_username'] ?? '', 'email');
        $this->saveSetting($conn, 'smtp_password', $_POST['smtp_password'] ?? '', 'email');
        $this->saveSetting($conn, 'smtp_from_name', $_POST['smtp_from_name'] ?? '', 'email');
        $this->saveSetting($conn, 'smtp_from_email', $_POST['smtp_from_email'] ?? '', 'email');
        
        $_SESSION['settings_success'] = "Configurações de email (SMTP) atualizadas com sucesso!";
        header("Location: " . url('admin/settings'));
        exit;
    }

    /**
     * Update notification settings
     */
    public function updateNotificationSettings()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Checkboxes - if not set, they're unchecked (0), if set they're checked (1)
        $this->saveSetting($conn, 'email_notifications', isset($_POST['email_notifications']) ? '1' : '0', 'notifications');
        $this->saveSetting($conn, 'sms_notifications', isset($_POST['sms_notifications']) ? '1' : '0', 'notifications');
        $this->saveSetting($conn, 'quota_reminders', isset($_POST['quota_reminders']) ? '1' : '0', 'notifications');
        
        $_SESSION['settings_success'] = "Configurações de notificações atualizadas com sucesso!";
        header("Location: " . url('admin/settings'));
        exit;
    }

    /**
     * Test email settings via AJAX using PHPMailer
     */
    public function testEmailSettings()
    {
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        $testEmail = $data['email'] ?? '';
        
        if (empty($testEmail)) {
            echo json_encode(['success' => false, 'message' => 'Email de destino não fornecido']);
            return;
        }
        
        $smtpHost = $data['smtp_host'] ?? '';
        $smtpPort = $data['smtp_port'] ?? '587';
        $smtpEncryption = $data['smtp_encryption'] ?? 'tls';
        $smtpUsername = $data['smtp_username'] ?? '';
        $smtpPassword = $data['smtp_password'] ?? '';
        
        if (empty($smtpHost) || empty($smtpUsername) || empty($smtpPassword)) {
            echo json_encode(['success' => false, 'message' => 'Preencha todos os campos SMTP antes de testar']);
            return;
        }
        
        // Use PHPMailer
        require_once __DIR__ . '/../../vendor/autoload.php';
        
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = $smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $smtpUsername;
            $mail->Password = $smtpPassword;
            
            // Set encryption
            if ($smtpEncryption === 'tls') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($smtpEncryption === 'ssl') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            }
            
            $mail->Port = (int) $smtpPort;
            $mail->CharSet = 'UTF-8';
            
            // Recipients
            $mail->setFrom($smtpUsername, '1º de Agosto');
            $mail->addAddress($testEmail);
            
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Teste de Email - 1º de Agosto';
            $mail->Body = '
                <html>
                <body style="font-family: Arial, sans-serif;">
                    <h2 style="color: #b91c1c;">Teste de Configuração de Email</h2>
                    <p>Este é um email de teste do sistema de gestão <strong>1º de Agosto</strong>.</p>
                    <p><strong>Servidor SMTP:</strong> ' . htmlspecialchars($smtpHost) . ':' . $smtpPort . '</p>
                    <p>Se você recebeu este email, a configuração SMTP está funcionando corretamente!</p>
                    <hr>
                    <p style="color: #666; font-size: 12px;">Enviado em ' . date('d/m/Y H:i:s') . '</p>
                </body>
                </html>
            ';
            $mail->AltBody = 'Teste de Email - 1º de Agosto. Servidor: ' . $smtpHost . ':' . $smtpPort;
            
            $mail->send();
            
            echo json_encode([
                'success' => true, 
                'message' => 'Email de teste enviado com sucesso para ' . $testEmail . '! Verifique sua caixa de entrada.'
            ]);
            
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            echo json_encode([
                'success' => false, 
                'message' => 'Erro ao enviar email: ' . $mail->ErrorInfo
            ]);
        }
    }

    // Backup page
    public function backup()
    {
        // Get backup list from backup directory
        $backups = [];
        $backupDir = __DIR__ . '/../../backups';
        
        if (is_dir($backupDir)) {
            $files = glob($backupDir . '/*.{sql,zip}', GLOB_BRACE);
            foreach ($files as $file) {
                $backups[] = [
                    'id' => basename($file),
                    'filename' => basename($file),
                    'type' => pathinfo($file, PATHINFO_EXTENSION) === 'sql' ? 'database' : 'full',
                    'size' => $this->formatBytes(filesize($file)),
                    'date' => date('d/m/Y H:i', filemtime($file))
                ];
            }
        }
        
        $this->view('admin/settings/backup', [
            'backups' => $backups,
            'lastBackup' => !empty($backups) ? $backups[0]['date'] : 'Nunca'
        ]);
    }

    // System info page
    public function system()
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Get MySQL version
        $mysqlVersion = $conn->query("SELECT VERSION()")->fetchColumn();
        
        // Get database size
        $dbName = getenv('DB_NAME') ?: 'clube_desportivo';
        $sizeQuery = $conn->prepare("
            SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size
            FROM information_schema.TABLES 
            WHERE table_schema = ?
        ");
        $sizeQuery->execute([$dbName]);
        $dbSize = $sizeQuery->fetchColumn() . ' MB';
        
        // Get table count
        $tableCount = $conn->query("SHOW TABLES")->rowCount();
        
        $this->view('admin/settings/system', [
            'mysqlVersion' => $mysqlVersion,
            'dbName' => $dbName,
            'dbSize' => $dbSize,
            'tableCount' => $tableCount,
            'dbCharset' => 'utf8mb4'
        ]);
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    // ========================================
    // BANK MANAGEMENT
    // ========================================
    
    public function banks()
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Create table if not exists
        $conn->exec("
            CREATE TABLE IF NOT EXISTS banks (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                abbreviation VARCHAR(50) NOT NULL,
                phone VARCHAR(50) NULL,
                email VARCHAR(255) NULL,
                logo VARCHAR(255) NULL,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        
        $stmt = $conn->query("SELECT * FROM banks ORDER BY name ASC");
        $banks = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('admin/banks/index', ['banks' => $banks]);
    }

    public function storeBank()
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("
            INSERT INTO banks (name, abbreviation, phone, email) 
            VALUES (:name, :abbreviation, :phone, :email)
        ");
        
        $stmt->execute([
            ':name' => $_POST['name'],
            ':abbreviation' => strtoupper($_POST['abbreviation']),
            ':phone' => $_POST['phone'] ?? null,
            ':email' => $_POST['email'] ?? null
        ]);
        
        header("Location: " . url('admin/banks'));
        exit;
    }

    public function updateBank($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("
            UPDATE banks 
            SET name = :name, abbreviation = :abbreviation, phone = :phone, email = :email 
            WHERE id = :id
        ");
        
        $stmt->execute([
            ':id' => $id,
            ':name' => $_POST['name'],
            ':abbreviation' => strtoupper($_POST['abbreviation']),
            ':phone' => $_POST['phone'] ?? null,
            ':email' => $_POST['email'] ?? null
        ]);
        
        header("Location: " . url('admin/banks'));
        exit;
    }

    public function toggleBank($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("UPDATE banks SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: " . url('admin/banks'));
        exit;
    }

    public function deleteBank($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("DELETE FROM banks WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: " . url('admin/banks'));
        exit;
    }

    // ========================================
    // BACKUP SYSTEM
    // ========================================
    
    public function createBackup()
    {
        $type = $_GET['type'] ?? 'database';
        $backupDir = __DIR__ . '/../../backups';
        
        // Create backup directory if not exists
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        $timestamp = date('Y-m-d_H-i-s');
        $filename = '';
        
        try {
            switch ($type) {
                case 'database':
                    $filename = $this->backupDatabase($backupDir, $timestamp);
                    break;
                case 'files':
                    $filename = $this->backupFiles($backupDir, $timestamp);
                    break;
                case 'full':
                    $filename = $this->backupFull($backupDir, $timestamp);
                    break;
                default:
                    $filename = $this->backupDatabase($backupDir, $timestamp);
            }
            
            $_SESSION['success'] = "Backup criado com sucesso: $filename";
        } catch (\Exception $e) {
            $_SESSION['error'] = "Erro ao criar backup: " . $e->getMessage();
        }
        
        header("Location: " . url('admin/backup'));
        exit;
    }
    
    private function backupDatabase($backupDir, $timestamp)
    {
        $filename = "backup_db_{$timestamp}.sql";
        $filepath = $backupDir . '/' . $filename;
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Get database name
        $dbName = $conn->query("SELECT DATABASE()")->fetchColumn();
        
        // Get all tables
        $tables = $conn->query("SHOW TABLES")->fetchAll(\PDO::FETCH_COLUMN);
        
        $sql = "-- Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: $dbName\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";
        
        foreach ($tables as $table) {
            // Get table structure
            $createStmt = $conn->query("SHOW CREATE TABLE `$table`")->fetch(\PDO::FETCH_ASSOC);
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $createStmt['Create Table'] . ";\n\n";
            
            // Get table data
            $rows = $conn->query("SELECT * FROM `$table`")->fetchAll(\PDO::FETCH_ASSOC);
            
            if (count($rows) > 0) {
                $columns = array_keys($rows[0]);
                $columnList = '`' . implode('`, `', $columns) . '`';
                
                foreach ($rows as $row) {
                    $values = array_map(function($val) use ($conn) {
                        if ($val === null) return 'NULL';
                        return $conn->quote($val);
                    }, $row);
                    $sql .= "INSERT INTO `$table` ($columnList) VALUES (" . implode(', ', $values) . ");\n";
                }
                $sql .= "\n";
            }
        }
        
        $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";
        
        file_put_contents($filepath, $sql);
        
        return $filename;
    }
    
    private function backupFiles($backupDir, $timestamp)
    {
        $filename = "backup_files_{$timestamp}.zip";
        $filepath = $backupDir . '/' . $filename;
        
        $zip = new \ZipArchive();
        if ($zip->open($filepath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \Exception("Não foi possível criar o arquivo ZIP");
        }
        
        // Backup uploads directory
        $uploadsDir = __DIR__ . '/../../public/uploads';
        if (is_dir($uploadsDir)) {
            $this->addFolderToZip($zip, $uploadsDir, 'uploads');
        }
        
        // Backup public/images directory
        $imagesDir = __DIR__ . '/../../public/images';
        if (is_dir($imagesDir)) {
            $this->addFolderToZip($zip, $imagesDir, 'images');
        }
        
        $zip->close();
        
        return $filename;
    }
    
    private function backupFull($backupDir, $timestamp)
    {
        $filename = "backup_full_{$timestamp}.zip";
        $filepath = $backupDir . '/' . $filename;
        
        $zip = new \ZipArchive();
        if ($zip->open($filepath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \Exception("Não foi possível criar o arquivo ZIP");
        }
        
        // First create database backup
        $dbBackupFile = $this->backupDatabase($backupDir, $timestamp);
        $zip->addFile($backupDir . '/' . $dbBackupFile, 'database/' . $dbBackupFile);
        
        // Add uploads
        $uploadsDir = __DIR__ . '/../../public/uploads';
        if (is_dir($uploadsDir)) {
            $this->addFolderToZip($zip, $uploadsDir, 'files/uploads');
        }
        
        // Add images
        $imagesDir = __DIR__ . '/../../public/images';
        if (is_dir($imagesDir)) {
            $this->addFolderToZip($zip, $imagesDir, 'files/images');
        }
        
        $zip->close();
        
        // Remove temporary database backup
        unlink($backupDir . '/' . $dbBackupFile);
        
        return $filename;
    }
    
    private function addFolderToZip($zip, $folder, $zipPath)
    {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($folder),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        
        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $zipPath . '/' . substr($filePath, strlen($folder) + 1);
                $zip->addFile($filePath, $relativePath);
            }
        }
    }
    
    public function downloadBackup()
    {
        $file = $_GET['file'] ?? '';
        $backupDir = __DIR__ . '/../../backups';
        $filepath = $backupDir . '/' . basename($file);
        
        if (!file_exists($filepath)) {
            $_SESSION['error'] = "Arquivo de backup não encontrado";
            header("Location: " . url('admin/backup'));
            exit;
        }
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($file) . '"');
        header('Content-Length: ' . filesize($filepath));
        header('Cache-Control: no-cache');
        
        readfile($filepath);
        exit;
    }
    
    public function deleteBackupFile()
    {
        $file = $_GET['file'] ?? '';
        $backupDir = __DIR__ . '/../../backups';
        $filepath = $backupDir . '/' . basename($file);
        
        if (file_exists($filepath)) {
            unlink($filepath);
            $_SESSION['success'] = "Backup excluído com sucesso";
        } else {
            $_SESSION['error'] = "Arquivo de backup não encontrado";
        }
        
        header("Location: " . url('admin/backup'));
        exit;
    }
    
    public function restoreBackup()
    {
        if (!isset($_FILES['backup_file']) || $_FILES['backup_file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Erro no upload do arquivo de backup";
            header("Location: " . url('admin/backup'));
            exit;
        }
        
        $file = $_FILES['backup_file'];
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        
        try {
            if ($extension === 'sql') {
                $this->restoreDatabase($file['tmp_name']);
                $_SESSION['success'] = "Banco de dados restaurado com sucesso";
            } elseif ($extension === 'zip') {
                $this->restoreFromZip($file['tmp_name']);
                $_SESSION['success'] = "Backup restaurado com sucesso";
            } else {
                $_SESSION['error'] = "Formato de arquivo não suportado. Use .sql ou .zip";
            }
        } catch (\Exception $e) {
            $_SESSION['error'] = "Erro ao restaurar backup: " . $e->getMessage();
        }
        
        header("Location: " . url('admin/backup'));
        exit;
    }
    
    private function restoreDatabase($filepath)
    {
        $sql = file_get_contents($filepath);
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Split SQL by semicolons and execute each statement
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^--/', $statement)) {
                $conn->exec($statement);
            }
        }
    }
    
    private function restoreFromZip($filepath)
    {
        $zip = new \ZipArchive();
        if ($zip->open($filepath) !== true) {
            throw new \Exception("Não foi possível abrir o arquivo ZIP");
        }
        
        $extractPath = __DIR__ . '/../../backups/temp_restore_' . time();
        $zip->extractTo($extractPath);
        $zip->close();
        
        // Look for SQL file in database folder
        $sqlFiles = glob($extractPath . '/database/*.sql');
        if (!empty($sqlFiles)) {
            $this->restoreDatabase($sqlFiles[0]);
        }
        
        // Restore files
        $filesPath = $extractPath . '/files';
        if (is_dir($filesPath . '/uploads')) {
            $this->copyDirectory($filesPath . '/uploads', __DIR__ . '/../../public/uploads');
        }
        if (is_dir($filesPath . '/images')) {
            $this->copyDirectory($filesPath . '/images', __DIR__ . '/../../public/images');
        }
        
        // Clean up temp directory
        $this->deleteDirectory($extractPath);
    }
    
    private function copyDirectory($source, $dest)
    {
        if (!is_dir($dest)) {
            mkdir($dest, 0755, true);
        }
        
        $files = scandir($source);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..') {
                $sourcePath = $source . '/' . $file;
                $destPath = $dest . '/' . $file;
                
                if (is_dir($sourcePath)) {
                    $this->copyDirectory($sourcePath, $destPath);
                } else {
                    copy($sourcePath, $destPath);
                }
            }
        }
    }
    
    private function deleteDirectory($dir)
    {
        if (!is_dir($dir)) return;
        
        $files = scandir($dir);
        foreach ($files as $file) {
            if ($file != '.' && $file != '..') {
                $path = $dir . '/' . $file;
                if (is_dir($path)) {
                    $this->deleteDirectory($path);
                } else {
                    unlink($path);
                }
            }
        }
        rmdir($dir);
    }

    public function memberRegistrationForm($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        // Get member data
        $stmt = $conn->prepare("
            SELECT m.*, u.name, u.email
            FROM members m
            JOIN users u ON m.user_id = u.id
            WHERE m.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $member = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$member) {
            header("Location: " . url('admin/members'));
            exit;
        }

        // Get quota statistics
        $quotaStmt = $conn->prepare("
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN mq.status = 'pago' THEN 1 ELSE 0 END) as paid,
                SUM(CASE WHEN mq.status = 'pendente' THEN 1 ELSE 0 END) as pending
            FROM member_quotas mq
            WHERE mq.member_id = :member_id
        ");
        $quotaStmt->execute([':member_id' => $id]);
        $quotaStats = $quotaStmt->fetch(\PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/member/registration_form.php';
    }

    public function quotaInvoice($id)
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();

        // Get quota data with member info
        $stmt = $conn->prepare("
            SELECT mq.*, q.name as quota_name,
                   m.id as member_id, m.category, m.phone, m.address, m.province, m.municipality,
                   u.name, u.email
            FROM member_quotas mq
            JOIN quotas q ON mq.quota_id = q.id
            JOIN members m ON mq.member_id = m.id
            JOIN users u ON m.user_id = u.id
            WHERE mq.id = :quota_id
        ");
        $stmt->execute([':quota_id' => $id]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$data) {
            header("Location: " . url('admin/quotas'));
            exit;
        }

        // Prepare member and quota arrays for the view
        $member = [
            'id' => $data['member_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'province' => $data['province'],
            'municipality' => $data['municipality'],
            'category' => $data['category']
        ];

        $quota = [
            'id' => $data['id'],
            'name' => $data['quota_name'],
            'value' => $data['amount'],
            'month' => $data['month'] . '/' . $data['year'],
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status']
        ];

        require __DIR__ . '/../Views/admin/quota_invoice.php';
    }

    // ========================================
    // BANK INVOICE MANAGEMENT
    // ========================================
    
    /**
     * List pending quotas for members with bank deduction enabled
     */
    public function bankInvoices()
    {
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Ensure bank_deduction column exists
        try {
            $conn->exec("ALTER TABLE members ADD COLUMN bank_deduction TINYINT(1) DEFAULT 0");
        } catch (\Exception $e) {
            // Column already exists
        }
        
        // Ensure invoice tracking columns exist in member_quotas
        try {
            $conn->exec("ALTER TABLE member_quotas ADD COLUMN invoice_sent TINYINT(1) DEFAULT 0");
            $conn->exec("ALTER TABLE member_quotas ADD COLUMN sent_to_bank_at DATETIME DEFAULT NULL");
        } catch (\Exception $e) {
            // Columns already exist
        }
        
        // Get pending quotas for bank-deduction members
        $stmt = $conn->prepare("
            SELECT mq.*, q.name as quota_name,
                   m.id as member_id, m.bank_id, m.account_number, m.iban, m.bank_deduction,
                   u.name as member_name, u.email as member_email,
                   b.name as bank_name, b.abbreviation as bank_abbr, b.email as bank_email
            FROM member_quotas mq
            JOIN quotas q ON mq.quota_id = q.id
            JOIN members m ON mq.member_id = m.id
            JOIN users u ON m.user_id = u.id
            LEFT JOIN banks b ON m.bank_id = b.id
            WHERE m.bank_deduction = 1 
              AND m.bank_id IS NOT NULL
              AND mq.status = 'pending'
            ORDER BY b.name, u.name, mq.year, mq.month
        ");
        $stmt->execute();
        $pendingQuotas = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Group by bank
        $quotasByBank = [];
        foreach ($pendingQuotas as $quota) {
            $bankId = $quota['bank_id'];
            if (!isset($quotasByBank[$bankId])) {
                $quotasByBank[$bankId] = [
                    'bank_name' => $quota['bank_name'],
                    'bank_abbr' => $quota['bank_abbr'],
                    'bank_email' => $quota['bank_email'],
                    'quotas' => []
                ];
            }
            $quotasByBank[$bankId]['quotas'][] = $quota;
        }
        
        // Get all banks for filter
        $banks = $conn->query("SELECT * FROM banks WHERE is_active = 1 ORDER BY name")->fetchAll(\PDO::FETCH_ASSOC);
        
        // Get all military members for bank deduction configuration (not Civil)
        $membersWithBank = $conn->query("
            SELECT m.id, m.bank_deduction, m.bank_id, m.category, u.name, b.abbreviation as bank_abbr
            FROM members m
            JOIN users u ON m.user_id = u.id
            LEFT JOIN banks b ON m.bank_id = b.id
            WHERE m.category != 'Civil'
            ORDER BY u.name
        ")->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('admin/bank_invoices/index', [
            'quotasByBank' => $quotasByBank,
            'pendingQuotas' => $pendingQuotas,
            'banks' => $banks,
            'membersWithBank' => $membersWithBank
        ]);
    }
    
    /**
     * Send single invoice to bank
     */
    public function sendBankInvoice($id)
    {
        session_start();
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Get quota details
        $stmt = $conn->prepare("
            SELECT mq.*, q.name as quota_name,
                   m.id as member_id, m.account_number, m.iban,
                   u.name as member_name,
                   b.name as bank_name, b.email as bank_email
            FROM member_quotas mq
            JOIN quotas q ON mq.quota_id = q.id
            JOIN members m ON mq.member_id = m.id
            JOIN users u ON m.user_id = u.id
            JOIN banks b ON m.bank_id = b.id
            WHERE mq.id = :quota_id
        ");
        $stmt->execute([':quota_id' => $id]);
        $quota = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$quota) {
            $_SESSION['error'] = "Quota não encontrada";
            header("Location: " . url('admin/bank-invoices'));
            exit;
        }
        
        if (empty($quota['bank_email'])) {
            $_SESSION['error'] = "O banco {$quota['bank_name']} não tem email configurado";
            header("Location: " . url('admin/bank-invoices'));
            exit;
        }
        
        // Send email (simplified - in production use PHPMailer)
        $success = $this->sendInvoiceEmail($quota);
        
        if ($success) {
            // Mark as sent
            $updateStmt = $conn->prepare("
                UPDATE member_quotas 
                SET invoice_sent = 1, sent_to_bank_at = NOW() 
                WHERE id = :id
            ");
            $updateStmt->execute([':id' => $id]);
            
            $_SESSION['success'] = "Factura enviada para {$quota['bank_name']} ({$quota['bank_email']})";
        } else {
            $_SESSION['error'] = "Erro ao enviar factura. Verifique as configurações de email.";
        }
        
        header("Location: " . url('admin/bank-invoices'));
        exit;
    }
    
    /**
     * Send bulk invoices to a specific bank
     */
    public function sendBulkBankInvoices()
    {
        session_start();
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $bankId = $_POST['bank_id'] ?? null;
        
        if (!$bankId) {
            $_SESSION['error'] = "Banco não especificado";
            header("Location: " . url('admin/bank-invoices'));
            exit;
        }
        
        // Get bank info
        $bankStmt = $conn->prepare("SELECT * FROM banks WHERE id = ?");
        $bankStmt->execute([$bankId]);
        $bank = $bankStmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$bank || empty($bank['email'])) {
            $_SESSION['error'] = "Banco não encontrado ou sem email configurado";
            header("Location: " . url('admin/bank-invoices'));
            exit;
        }
        
        // Get all pending quotas for this bank
        $stmt = $conn->prepare("
            SELECT mq.*, q.name as quota_name,
                   m.id as member_id, m.account_number, m.iban,
                   u.name as member_name
            FROM member_quotas mq
            JOIN quotas q ON mq.quota_id = q.id
            JOIN members m ON mq.member_id = m.id
            JOIN users u ON m.user_id = u.id
            WHERE m.bank_id = :bank_id 
              AND m.bank_deduction = 1
              AND mq.status = 'pending'
              AND (mq.invoice_sent = 0 OR mq.invoice_sent IS NULL)
        ");
        $stmt->execute([':bank_id' => $bankId]);
        $quotas = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        if (empty($quotas)) {
            $_SESSION['error'] = "Não há facturas pendentes para este banco";
            header("Location: " . url('admin/bank-invoices'));
            exit;
        }
        
        // Send consolidated email
        $success = $this->sendBulkInvoiceEmail($bank, $quotas);
        
        if ($success) {
            // Mark all as sent
            $quotaIds = array_column($quotas, 'id');
            $placeholders = implode(',', array_fill(0, count($quotaIds), '?'));
            $updateStmt = $conn->prepare("
                UPDATE member_quotas 
                SET invoice_sent = 1, sent_to_bank_at = NOW() 
                WHERE id IN ($placeholders)
            ");
            $updateStmt->execute($quotaIds);
            
            $count = count($quotas);
            $_SESSION['success'] = "$count factura(s) enviada(s) para {$bank['name']} ({$bank['email']})";
        } else {
            $_SESSION['error'] = "Erro ao enviar facturas. Verifique as configurações de email.";
        }
        
        header("Location: " . url('admin/bank-invoices'));
        exit;
    }
    
    /**
     * Approve bank invoice payments (mark quotas as paid and notify members)
     */
    public function approveBankInvoices()
    {
        $this->checkAdminAuth();
        
        error_log("approveBankInvoices called - POST data: " . print_r($_POST, true));
        
        $quotaIds = $_POST['quota_ids'] ?? [];
        
        error_log("Quota IDs to approve: " . print_r($quotaIds, true));
        
        if (empty($quotaIds)) {
            $_SESSION['error'] = "Nenhuma quota selecionada para aprovação";
            error_log("approveBankInvoices: No quota IDs provided");
            header("Location: " . url('admin/bank-invoices'));
            exit;
        }
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        // Ensure required columns exist
        try {
            $conn->exec("ALTER TABLE member_quotas ADD COLUMN paid_at DATETIME DEFAULT NULL");
        } catch (\Exception $e) { /* Column already exists */ }
        try {
            $conn->exec("ALTER TABLE member_quotas ADD COLUMN payment_method VARCHAR(50) DEFAULT NULL");
        } catch (\Exception $e) { /* Column already exists */ }
        
        try {
            $conn->beginTransaction();
            
            // Get quota details for notifications
            $placeholders = implode(',', array_fill(0, count($quotaIds), '?'));
            $stmt = $conn->prepare("
                SELECT mq.*, q.name as quota_name, m.id as member_id, m.user_id, u.name as member_name
                FROM member_quotas mq
                JOIN quotas q ON mq.quota_id = q.id
                JOIN members m ON mq.member_id = m.id
                JOIN users u ON m.user_id = u.id
                WHERE mq.id IN ($placeholders)
            ");
            $stmt->execute($quotaIds);
            $quotas = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            // Update quota status to paid
            $updateStmt = $conn->prepare("
                UPDATE member_quotas 
                SET status = 'paid', paid_at = NOW(), payment_method = 'bank_deduction' 
                WHERE id IN ($placeholders)
            ");
            $updateStmt->execute($quotaIds);
            
            // Create notifications for each member
            $notifyStmt = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type, reference_id, created_at, is_read) 
                VALUES (?, ?, ?, 'payment', ?, NOW(), 0)
            ");
            
            foreach ($quotas as $quota) {
                $title = "Pagamento Confirmado";
                $message = "Sua quota de {$quota['month']}/{$quota['year']} ({$quota['quota_name']}) foi paga via desconto bancário. Valor: " . number_format($quota['amount'], 0, ',', '.') . " Kz";
                // Using member_id due to FK constraint on members table
                $notifyStmt->execute([$quota['member_id'], $title, $message, $quota['id']]);
            }
            
            $conn->commit();
            
            $count = count($quotaIds);
            $_SESSION['success'] = "$count pagamento(s) aprovado(s) com sucesso! Os sócios foram notificados.";
            
        } catch (\Exception $e) {
            $conn->rollBack();
            error_log("Bank approval error: " . $e->getMessage());
            $_SESSION['error'] = "Erro ao aprovar pagamentos: " . $e->getMessage();
        }
        
        header("Location: " . url('admin/bank-invoices'));
        exit;
    }

    /**
     * Update member's bank deduction status
     */
    public function updateBankDeduction($id)
    {
        session_start();
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        $bankDeduction = isset($_POST['bank_deduction']) ? 1 : 0;
        
        $stmt = $conn->prepare("UPDATE members SET bank_deduction = :bank_deduction WHERE id = :id");
        $stmt->execute([
            ':bank_deduction' => $bankDeduction,
            ':id' => $id
        ]);
        
        $_SESSION['success'] = $bankDeduction 
            ? "Membro configurado para desconto bancário" 
            : "Desconto bancário desativado para o membro";
        
        header("Location: " . url('admin/bank-invoices'));
        exit;
    }
    
    /**
     * Send invoice email to bank (single) using PHPMailer
     */
    private function sendInvoiceEmail($quota)
    {
        require_once __DIR__ . '/../../vendor/autoload.php';
        
        // Get SMTP settings from database
        $db = new \App\Core\Database();
        $conn = $db->connect();
        $stmt = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_group = 'email'");
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $smtp = [];
        foreach ($rows as $row) {
            $smtp[$row['setting_key']] = $row['setting_value'];
        }
        
        // Get payment/bank settings for platform account details
        $stmt = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_group = 'payment'");
        $paymentRows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $payment = [];
        foreach ($paymentRows as $row) {
            $payment[$row['setting_key']] = $row['setting_value'];
        }
        
        // Platform bank details - with fallbacks
        $platformIban = $payment['platform_iban'] ?? $payment['iban'] ?? 'AO06 0040 0000 1234 5678 9012 3';
        $platformAccount = $payment['platform_account'] ?? $payment['account_number'] ?? '12345678901';
        $platformBankName = $payment['platform_bank_name'] ?? $payment['bank_name'] ?? 'BAI - Banco Angolano de Investimentos';
        
        if (empty($smtp['smtp_host']) || empty($smtp['smtp_username']) || empty($smtp['smtp_password'])) {
            error_log("[BankInvoice] ERROR: Missing SMTP configuration");
            return false;
        }
        
        // Validate bank email
        if (empty($quota['bank_email']) || !filter_var($quota['bank_email'], FILTER_VALIDATE_EMAIL)) {
            error_log("[BankInvoice] ERROR: Invalid bank email: " . ($quota['bank_email'] ?? 'empty'));
            return false;
        }
        
        // Debug log
        error_log("[BankInvoice] Sending to: " . $quota['bank_email'] . " for member: " . $quota['member_name']);
        
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = $smtp['smtp_host'];
            $mail->SMTPAuth = true;
            $mail->Username = $smtp['smtp_username'];
            $mail->Password = $smtp['smtp_password'];
            
            $encryption = $smtp['smtp_encryption'] ?? 'tls';
            if ($encryption === 'tls') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($encryption === 'ssl') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            }
            
            $mail->Port = (int) ($smtp['smtp_port'] ?? 587);
            $mail->CharSet = 'UTF-8';
            
            $fromName = $smtp['smtp_from_name'] ?? '1º de Agosto';
            $fromEmail = $smtp['smtp_from_email'] ?: $smtp['smtp_username'];
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($quota['bank_email']);
            
            $mail->isHTML(true);
            $mail->Subject = "Factura de Quota - {$quota['member_name']} - {$quota['month']}/{$quota['year']}";
            $mail->Body = "
                <html>
                <head><meta charset='utf-8'></head>
                <body style='font-family: Arial, sans-serif;'>
                    <h2 style='color: #b91c1c;'>Clube Desportivo 1º de Agosto</h2>
                    <h3>Factura de Cobrança de Quota</h3>
                    
                    <h4 style='color: #374151; margin-top: 24px;'>Dados do Sócio (para débito):</h4>
                    <table style='border-collapse: collapse; width: 100%; margin: 10px 0;'>
                        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Sócio:</strong></td><td style='padding: 10px; border: 1px solid #ddd;'>{$quota['member_name']}</td></tr>
                        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Conta:</strong></td><td style='padding: 10px; border: 1px solid #ddd;'>{$quota['account_number']}</td></tr>
                        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>IBAN:</strong></td><td style='padding: 10px; border: 1px solid #ddd;'>{$quota['iban']}</td></tr>
                        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Quota:</strong></td><td style='padding: 10px; border: 1px solid #ddd;'>{$quota['quota_name']}</td></tr>
                        <tr><td style='padding: 10px; border: 1px solid #ddd;'><strong>Período:</strong></td><td style='padding: 10px; border: 1px solid #ddd;'>{$quota['month']}/{$quota['year']}</td></tr>
                        <tr style='background: #f4f4f4;'><td style='padding: 10px; border: 1px solid #ddd;'><strong>Valor:</strong></td><td style='padding: 10px; border: 1px solid #ddd; font-weight: bold; color: #b91c1c;'>" . number_format($quota['amount'], 2, ',', '.') . " Kz</td></tr>
                    </table>
                    
                    <h4 style='color: #374151; margin-top: 24px;'>Coordenadas Bancárias do Clube (para crédito):</h4>
                    <table style='border-collapse: collapse; width: 100%; margin: 10px 0; background: #fef2f2;'>
                        <tr><td style='padding: 10px; border: 1px solid #fecaca;'><strong>Banco:</strong></td><td style='padding: 10px; border: 1px solid #fecaca;'>{$platformBankName}</td></tr>
                        <tr><td style='padding: 10px; border: 1px solid #fecaca;'><strong>Nº Conta:</strong></td><td style='padding: 10px; border: 1px solid #fecaca; font-family: monospace;'>{$platformAccount}</td></tr>
                        <tr><td style='padding: 10px; border: 1px solid #fecaca;'><strong>IBAN:</strong></td><td style='padding: 10px; border: 1px solid #fecaca; font-family: monospace;'>{$platformIban}</td></tr>
                    </table>
                    
                    <p style='margin-top: 20px;'>Solicitamos o desconto do valor acima na conta do sócio e transferência para a conta do Clube.</p>
                    <p>Atenciosamente,<br><strong>Clube Desportivo 1º de Agosto</strong></p>
                </body>
                </html>
            ";
            
            $mail->send();
            return true;
            
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            error_log("Email send error: " . $mail->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Send bulk invoice email to bank using PHPMailer
     */
    private function sendBulkInvoiceEmail($bank, $quotas)
    {
        require_once __DIR__ . '/../../vendor/autoload.php';
        
        // Get SMTP settings from database
        $db = new \App\Core\Database();
        $conn = $db->connect();
        $stmt = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_group = 'email'");
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $smtp = [];
        foreach ($rows as $row) {
            $smtp[$row['setting_key']] = $row['setting_value'];
        }
        
        // Get payment/bank settings for platform account details
        $stmt = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_group = 'payment'");
        $paymentRows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $payment = [];
        foreach ($paymentRows as $row) {
            $payment[$row['setting_key']] = $row['setting_value'];
        }
        
        // Platform bank details - with fallbacks
        $platformIban = $payment['platform_iban'] ?? $payment['iban'] ?? 'AO06 0040 0000 1234 5678 9012 3';
        $platformAccount = $payment['platform_account'] ?? $payment['account_number'] ?? '12345678901';
        $platformBankName = $payment['platform_bank_name'] ?? $payment['bank_name'] ?? 'BAI - Banco Angolano de Investimentos';
        
        if (empty($smtp['smtp_host']) || empty($smtp['smtp_username']) || empty($smtp['smtp_password'])) {
            error_log("[BankInvoice BULK] ERROR: Missing SMTP configuration");
            return false;
        }
        
        // Validate bank email
        if (empty($bank['email']) || !filter_var($bank['email'], FILTER_VALIDATE_EMAIL)) {
            error_log("[BankInvoice BULK] ERROR: Invalid bank email: " . ($bank['email'] ?? 'empty'));
            return false;
        }
        
        // Debug log
        error_log("[BankInvoice BULK] Sending " . count($quotas) . " invoice(s) to: " . $bank['email'] . " (" . $bank['name'] . ")");
        
        $totalAmount = array_sum(array_column($quotas, 'amount'));
        
        $tableRows = '';
        foreach ($quotas as $quota) {
            $tableRows .= "<tr>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$quota['member_name']}</td>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$quota['account_number']}</td>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$quota['iban']}</td>
                <td style='padding: 8px; border: 1px solid #ddd;'>{$quota['month']}/{$quota['year']}</td>
                <td style='padding: 8px; border: 1px solid #ddd; text-align: right;'>" . number_format($quota['amount'], 2, ',', '.') . " Kz</td>
            </tr>";
        }
        
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        
        try {
            $mail->isSMTP();
            $mail->Host = $smtp['smtp_host'];
            $mail->SMTPAuth = true;
            $mail->Username = $smtp['smtp_username'];
            $mail->Password = $smtp['smtp_password'];
            
            $encryption = $smtp['smtp_encryption'] ?? 'tls';
            if ($encryption === 'tls') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($encryption === 'ssl') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            }
            
            $mail->Port = (int) ($smtp['smtp_port'] ?? 587);
            $mail->CharSet = 'UTF-8';
            
            $fromName = $smtp['smtp_from_name'] ?? '1º de Agosto';
            $fromEmail = $smtp['smtp_from_email'] ?: $smtp['smtp_username'];
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($bank['email']);
            
            $mail->isHTML(true);
            $mail->Subject = "Facturas de Quotas - Clube 1º de Agosto - " . date('m/Y');
            $mail->Body = "
                <html>
                <head><meta charset='utf-8'></head>
                <body style='font-family: Arial, sans-serif;'>
                    <h2 style='color: #b91c1c;'>Clube Desportivo 1º de Agosto</h2>
                    <h3>Relação de Quotas para Desconto em Folha</h3>
                    <p><strong>Banco:</strong> {$bank['name']} ({$bank['abbreviation']})</p>
                    <p><strong>Data:</strong> " . date('d/m/Y') . "</p>
                    
                    <h4 style='color: #374151; margin-top: 24px;'>Sócios para Débito:</h4>
                    <table style='border-collapse: collapse; width: 100%; margin: 10px 0;'>
                        <thead>
                            <tr style='background: #b91c1c; color: white;'>
                                <th style='padding: 10px; border: 1px solid #ddd;'>Sócio</th>
                                <th style='padding: 10px; border: 1px solid #ddd;'>Conta</th>
                                <th style='padding: 10px; border: 1px solid #ddd;'>IBAN</th>
                                <th style='padding: 10px; border: 1px solid #ddd;'>Período</th>
                                <th style='padding: 10px; border: 1px solid #ddd;'>Valor</th>
                            </tr>
                        </thead>
                        <tbody>$tableRows</tbody>
                        <tfoot>
                            <tr style='background: #f4f4f4; font-weight: bold;'>
                                <td colspan='4' style='padding: 10px; border: 1px solid #ddd; text-align: right;'>TOTAL:</td>
                                <td style='padding: 10px; border: 1px solid #ddd; text-align: right; color: #b91c1c;'>" . number_format($totalAmount, 2, ',', '.') . " Kz</td>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <h4 style='color: #374151; margin-top: 24px;'>Coordenadas Bancárias do Clube (para crédito):</h4>
                    <table style='border-collapse: collapse; width: 100%; margin: 10px 0; background: #fef2f2;'>
                        <tr><td style='padding: 10px; border: 1px solid #fecaca; width: 150px;'><strong>Banco:</strong></td><td style='padding: 10px; border: 1px solid #fecaca;'>{$platformBankName}</td></tr>
                        <tr><td style='padding: 10px; border: 1px solid #fecaca;'><strong>Nº Conta:</strong></td><td style='padding: 10px; border: 1px solid #fecaca; font-family: monospace;'>{$platformAccount}</td></tr>
                        <tr><td style='padding: 10px; border: 1px solid #fecaca;'><strong>IBAN:</strong></td><td style='padding: 10px; border: 1px solid #fecaca; font-family: monospace;'>{$platformIban}</td></tr>
                    </table>
                    
                    <p style='margin-top: 20px;'>Solicitamos o desconto dos valores acima nas respectivas contas dos sócios e transferência do total para a conta do Clube.</p>
                    <p>Atenciosamente,<br><strong>Clube Desportivo 1º de Agosto</strong></p>
                </body>
                </html>
            ";
            
            $mail->send();
            return true;
            
        } catch (\PHPMailer\PHPMailer\Exception $e) {
            error_log("Bulk email send error: " . $mail->ErrorInfo);
            return false;
        }
    }

    /**
     * Approve bank payments (bulk)
     */
    public function approveBankPayment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . url('admin/bank-invoices'));
            exit;
        }

        $quotaIds = $_POST['quota_ids'] ?? [];

        if (empty($quotaIds)) {
            $_SESSION['error'] = "Nenhuma factura selecionada.";
            header("Location: " . url('admin/bank-invoices'));
            exit;
        }

        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            $conn->beginTransaction();

            $placeholders = implode(',', array_fill(0, count($quotaIds), '?'));
            
            // 1. Get Quota Details for Notifications
            $stmt = $conn->prepare("
                SELECT mq.id, mq.quota_id, mq.month, mq.year, mq.member_id, mq.amount,
                       m.user_id, q.name as quota_name
                FROM member_quotas mq
                JOIN members m ON mq.member_id = m.id
                JOIN quotas q ON mq.quota_id = q.id
                WHERE mq.id IN ($placeholders) AND mq.status != 'paid'
            ");
            $stmt->execute($quotaIds);
            $quotasToUpdate = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            
            if (empty($quotasToUpdate)) {
                throw new \Exception("Nenhuma quota pendente encontrada para os IDs selecionados.");
            }

            // 2. Update Status to Paid
            $updateStmt = $conn->prepare("
                UPDATE member_quotas 
                SET status = 'paid', paid_at = NOW(), payment_method = 'bank_deduction' 
                WHERE id = ?
            ");

            // 3. Create Notification
            $notifyStmt = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type, reference_id, created_at, is_read) 
                VALUES (?, ?, ?, 'payment', ?, NOW(), 0)
            ");

            foreach ($quotasToUpdate as $quota) {
                // Update
                $updateStmt->execute([$quota['id']]);
                
                // Notify
                $title = "Pagamento Confirmado";
                $message = "Sua quota de {$quota['month']}/{$quota['year']} ({$quota['quota_name']}) foi paga via desconto bancário.";
                $notifyStmt->execute([$quota['user_id'], $title, $message, $quota['id']]);
            }

            $conn->commit();
            
            $count = count($quotasToUpdate);
            $_SESSION['success'] = "$count pagamento(s) aprovado(s) com sucesso!";
            
        } catch (\Exception $e) {
            $conn->rollBack();
            error_log("Approval error: " . $e->getMessage());
            $_SESSION['error'] = "Erro ao aprovar pagamentos: " . $e->getMessage();
        }

        header("Location: " . url('admin/bank-invoices'));
        exit;
    }

    /**
     * Show admin profile
     */
    public function profile()
    {
        $this->checkAdminAuth();
        
        $adminId = $_SESSION['user_id'];
        $db = new \App\Core\Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$adminId]);
        $admin = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Fetch roles for dropdown
        $roles = [];
        try {
            $stmt = $conn->query("SELECT * FROM admin_roles WHERE is_active = 1 ORDER BY name");
            $roles = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            // Table might not exist yet
        }

        $this->view('admin/settings/profile', ['admin' => $admin, 'roles' => $roles]);
    }

    /**
     * Update admin profile
     */
    public function updateProfile()
    {
        $this->checkAdminAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/profile');
            return;
        }

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        
        // Basic validation
        if (empty($name) || empty($email)) {
            $_SESSION['error'] = 'Nome e Email são obrigatórios.';
            $this->redirect('/admin/profile');
            return;
        }

        // Get current admin ID
        $adminId = $_SESSION['user_id'];
        
        $db = new \App\Core\Database();
        $conn = $db->connect();
        
        try {
            // Check if email is taken by another user
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $adminId]);
            if ($stmt->fetch()) {
                $_SESSION['error'] = 'Este email já está em uso por outro usuário.';
                $this->redirect('/admin/profile');
                return;
            }

            // Ensure phone and role_id columns exist
            try {
                $conn->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(50) DEFAULT NULL");
            } catch (\Exception $e) { /* Column already exists */ }
            try {
                $conn->exec("ALTER TABLE users ADD COLUMN role_id INT DEFAULT NULL");
            } catch (\Exception $e) { /* Column already exists */ }

            // Get role_id from POST
            $role_id = !empty($_POST['role_id']) ? $_POST['role_id'] : null;

            // Update user including phone and role_id
            $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ?, role_id = ? WHERE id = ?");
            if ($stmt->execute([$name, $email, $phone, $role_id, $adminId])) {
                // Update session
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['success'] = 'Perfil atualizado com sucesso!';
            } else {
                $_SESSION['error'] = 'Erro ao atualizar perfil.';
            }
        } catch (\PDOException $e) {
            error_log("Profile update error: " . $e->getMessage());
            $_SESSION['error'] = 'Erro ao atualizar perfil: ' . $e->getMessage();
        }
        
        $this->redirect('/admin/profile');
    }

    /**
     * Update admin profile photo
     */
    public function updateProfilePhoto()
    {
        $this->checkAdminAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/profile');
            return;
        }
        
        if (!isset($_FILES['profile_photo']) || $_FILES['profile_photo']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'Erro ao enviar a foto. Tente novamente.';
            $this->redirect('/admin/profile');
            return;
        }
        
        $file = $_FILES['profile_photo'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            $_SESSION['error'] = 'Tipo de arquivo não permitido. Use JPG, PNG, GIF ou WebP.';
            $this->redirect('/admin/profile');
            return;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
            $_SESSION['error'] = 'A foto deve ter no máximo 5MB.';
            $this->redirect('/admin/profile');
            return;
        }
        
        $adminId = $_SESSION['user_id'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'admin_' . $adminId . '_' . time() . '.' . $ext;
        $uploadDir = 'public/uploads/profiles/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $uploadPath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $db = new \App\Core\Database();
            $conn = $db->connect();
            
            try {
                // Ensure profile_photo column exists
                $conn->exec("ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) DEFAULT NULL");
            } catch (\Exception $e) { /* Column already exists */ }
            
            try {
                $stmt = $conn->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
                $stmt->execute([$uploadPath, $adminId]);
                $_SESSION['success'] = 'Foto de perfil atualizada com sucesso!';
            } catch (\Exception $e) {
                error_log("Profile photo update error: " . $e->getMessage());
                $_SESSION['error'] = 'Erro ao salvar foto no banco de dados.';
            }
        } else {
            $_SESSION['error'] = 'Erro ao salvar a foto. Tente novamente.';
        }
        
        $this->redirect('/admin/profile');
    }

    /**
     * Update admin password
     */
    public function updatePassword()
    {
        $this->checkAdminAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/profile');
            return;
        }

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $_SESSION['error'] = 'Todos os campos são obrigatórios.';
            $this->redirect('/admin/profile');
            return;
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['error'] = 'A nova senha e a confirmação não coincidem.';
            $this->redirect('/admin/profile');
            return;
        }
        
        if (strlen($newPassword) < 8) {
            $_SESSION['error'] = 'A nova senha deve ter pelo menos 8 caracteres.';
            $this->redirect('/admin/profile');
            return;
        }

        $adminId = $_SESSION['user_id'];
        $db = new \App\Core\Database();
        $conn = $db->connect();

        try {
            // Verify current password
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$adminId]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$user || !password_verify($currentPassword, $user['password'])) {
                $_SESSION['error'] = 'Senha atual incorreta.';
                $this->redirect('/admin/profile');
                return;
            }

            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            
            if ($updateStmt->execute([$hashedPassword, $adminId])) {
                $_SESSION['success'] = 'Senha alterada com sucesso!';
            } else {
                $_SESSION['error'] = 'Erro ao atualizar senha.';
            }

        } catch (\PDOException $e) {
            error_log("Password update error: " . $e->getMessage());
            $_SESSION['error'] = 'Erro ao atualizar senha.';
        }

        $this->redirect('/admin/profile');
    }
}
