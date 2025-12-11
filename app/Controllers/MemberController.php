<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class MemberController extends Controller
{
    public function card()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        // Ensure only members can access member pages
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $this->redirect('admin/dashboard');
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT * FROM members WHERE user_id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$member) {
            echo "Member not found.";
            return;
        }

        $cardStyle = $this->getCardStyle($member['category']);
        $this->view('member/card', ['member' => $member, 'cardStyle' => $cardStyle]);
    }

    public function dashboard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        // Ensure only members can access the member dashboard
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $this->redirect('admin/dashboard');
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT m.*, u.name, u.email FROM members m JOIN users u ON m.user_id = u.id WHERE m.user_id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$member) {
             // Fetch user data to at least have name and email
             $stmt = $conn->prepare("SELECT name, email FROM users WHERE id = :id");
             $stmt->bindParam(':id', $userId);
             $stmt->execute();
             $user = $stmt->fetch(PDO::FETCH_ASSOC);

             $member = [
                'id' => 0,
                'user_id' => $userId,
                'name' => $user['name'] ?? 'Membro',
                'email' => $user['email'] ?? '',
                'category' => 'Bronze',
                'card_number' => 'PENDENTE',
                'profile_photo' => '',
                'province' => '',
                'municipality' => '',
                'phone' => '',
                'address' => ''
            ];
        }

        // Fetch paid quotas for payment history
        $payments = [];
        if ($member && $member['id'] > 0) {
            try {
                $stmt = $conn->prepare("
                    SELECT mq.*, q.name as quota_name, q.card_type,
                           mq.paid_at as payment_date
                    FROM member_quotas mq 
                    JOIN quotas q ON mq.quota_id = q.id 
                    WHERE mq.member_id = :member_id AND mq.status = 'paid' 
                    ORDER BY mq.paid_at DESC, mq.year DESC, mq.month DESC
                    LIMIT 10
                ");
                $stmt->bindParam(':member_id', $member['id']);
                $stmt->execute();
                $paidQuotas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($paidQuotas as $quota) {
                    $payments[] = [
                        'id' => $quota['id'],
                        'month_paid' => ($quota['month'] ?? '') . '/' . ($quota['year'] ?? ''),
                        'description' => 'Quota ' . $quota['quota_name'] . ' - ' . $quota['month'] . '/' . $quota['year'],
                        'amount' => $quota['amount'],
                        'payment_date' => $quota['payment_date'] ?? $quota['updated_at'] ?? date('Y-m-d'),
                        'status' => 'paid',
                        'method' => $quota['payment_method'] ?? 'Desconto em Folha'
                    ];
                }
            } catch (\Exception $e) {
                // Table might not have paid_at column yet
                error_log("Payment history error: " . $e->getMessage());
            }
        }

        // Fetch pending quotas from member_quotas table
        $pendingPayments = [];
        if ($member && $member['id'] > 0) {
            try {
                $stmt = $conn->prepare("
                    SELECT mq.*, q.name as quota_name, q.card_type 
                    FROM member_quotas mq 
                    JOIN quotas q ON mq.quota_id = q.id 
                    WHERE mq.member_id = :member_id AND mq.status = 'pending' 
                    ORDER BY mq.year DESC, mq.month DESC
                ");
                $stmt->bindParam(':member_id', $member['id']);
                $stmt->execute();
                $quotas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($quotas as $quota) {
                    $pendingPayments[] = [
                        'id' => $quota['id'],
                        'month' => $quota['month'] . ' ' . $quota['year'],
                        'amount' => $quota['amount'],
                        'quota_name' => $quota['quota_name'],
                        'card_type' => $quota['card_type'],
                        'due_date' => $quota['due_date']
                    ];
                }
            } catch (\Exception $e) {
                // Table might not exist yet
            }
        }

        // Fetch messages
        $messages = [];
        $msgCount = 0;
        try {
            $stmt = $conn->prepare("
                SELECT m.*, u.name as sender_name 
                FROM messages m 
                JOIN users u ON m.sender_id = u.id 
                WHERE m.receiver_id = :user_id 
                ORDER BY m.created_at DESC
            ");
            $stmt->bindParam(':user_id', $userId);
            $stmt->execute();
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM messages WHERE receiver_id = :user_id AND is_read = 0");
            $stmt->bindParam(':user_id', $userId);
            $stmt->execute();
            $msgCount = $stmt->fetch(PDO::FETCH_ASSOC)['unread_count'];
        } catch (\Exception $e) {
            // Table might not exist yet
        }

        // Fetch notifications (use member id, not user id)
        $notifications = [];
        $notifCount = 0;
        if ($member && $member['id'] > 0) {
            try {
                $stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = :member_id ORDER BY created_at DESC");
                $stmt->bindParam(':member_id', $member['id']);
                $stmt->execute();
                $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $stmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = :member_id AND is_read = 0");
                $stmt->bindParam(':member_id', $member['id']);
                $stmt->execute();
                $notifCount = $stmt->fetch(PDO::FETCH_ASSOC)['unread_count'];
            } catch (\Exception $e) {
                // Table might not exist yet
            }
        }

        $cardStyle = $this->getCardStyle($member['category'] ?? 'bronze');

        $this->viewWithoutLayout('member/dashboard', [
            'member' => $member,
            'payments' => $payments,
            'pendingPayments' => $pendingPayments,
            'messages' => $messages,
            'msgCount' => $msgCount,
            'notifications' => $notifications,
            'notifCount' => $notifCount,
            'cardStyle' => $cardStyle
        ]);
    }

    /**
     * Display member's quota history (pending and paid)
     */
    public function quotas()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        // Ensure only members can access member pages
        if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
            $this->redirect('admin/dashboard');
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        // Get member data
        $stmt = $conn->prepare("SELECT m.*, u.name, u.email FROM members m JOIN users u ON m.user_id = u.id WHERE m.user_id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$member) {
            $this->redirect('/member/dashboard');
            return;
        }

        // Get all quotas for this member
        $stmt = $conn->prepare("
            SELECT mq.*, q.name as quota_name
            FROM member_quotas mq
            LEFT JOIN quotas q ON mq.quota_id = q.id
            WHERE mq.member_id = :member_id
            ORDER BY mq.year DESC, 
                     FIELD(mq.month, 'Dezembro','Novembro','Outubro','Setembro','Agosto','Julho','Junho','Maio','Abril','Março','Fevereiro','Janeiro')
        ");
        $stmt->execute([':member_id' => $member['id']]);
        $allQuotas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Separate pending and paid quotas
        $pendingQuotas = array_filter($allQuotas, fn($q) => $q['status'] === 'pending');
        $paidQuotas = array_filter($allQuotas, fn($q) => $q['status'] === 'paid');

        // Calculate totals
        $totalPending = array_sum(array_column($pendingQuotas, 'amount'));
        $totalPaid = array_sum(array_column($paidQuotas, 'amount'));

        // Get bank information if member has bank assigned
        $bank = null;
        if (!empty($member['bank_id'])) {
            $stmt = $conn->prepare("SELECT * FROM banks WHERE id = :id");
            $stmt->execute([':id' => $member['bank_id']]);
            $bank = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        $this->viewWithoutLayout('member/quotas', [
            'member' => $member,
            'pendingQuotas' => $pendingQuotas,
            'paidQuotas' => $paidQuotas,
            'totalPending' => $totalPending,
            'totalPaid' => $totalPaid,
            'bank' => $bank
        ]);
    }

    /**
     * Toggle bank deduction for member (only for military members)
     */
    public function toggleBankDeduction()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        // Get member data
        $stmt = $conn->prepare("SELECT id, category, bank_id FROM members WHERE user_id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$member) {
            $this->redirect('/member/quotas');
            return;
        }

        // Check if member is military (not Civil)
        $isMilitary = $member['category'] !== 'Civil';
        
        if (!$isMilitary) {
            $_SESSION['quota_error'] = "Apenas membros militares podem ativar o desconto bancário.";
            $this->redirect('/member/quotas');
            return;
        }

        // Check if member has a bank associated
        if (empty($member['bank_id'])) {
            $_SESSION['quota_error'] = "Deve ter um banco associado para ativar o desconto bancário.";
            $this->redirect('/member/quotas');
            return;
        }

        // Toggle bank deduction
        $bankDeduction = isset($_POST['bank_deduction']) ? 1 : 0;
        
        $stmt = $conn->prepare("UPDATE members SET bank_deduction = :bank_deduction WHERE id = :id");
        $stmt->execute([
            ':bank_deduction' => $bankDeduction,
            ':id' => $member['id']
        ]);

        $_SESSION['quota_success'] = $bankDeduction 
            ? "Desconto bancário ativado com sucesso!" 
            : "Desconto bancário desativado. As cotas devem ser pagas manualmente.";

        $this->redirect('/member/quotas');
    }

    public function editProfile()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT m.*, u.name, u.email FROM members m JOIN users u ON m.user_id = u.id WHERE m.user_id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->view('member/edit_profile', ['member' => $member]);
    }

    public function updateProfile()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user_id'];
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $category = $_POST['category'] ?? '';
        $cardType = $_POST['card_type'] ?? '';
        $province = $_POST['province'] ?? '';
        $municipality = $_POST['municipality'] ?? '';
        $address = $_POST['address'] ?? '';
        
        $bi = !empty($_POST['bi']) ? $_POST['bi'] : null;
        $nip = !empty($_POST['nip']) ? $_POST['nip'] : null;
        $military_rank = !empty($_POST['military_rank']) ? $_POST['military_rank'] : null;
        $unit = !empty($_POST['unit']) ? $_POST['unit'] : null;
        
        // Bank details
        $bank_id = !empty($_POST['bank_id']) ? $_POST['bank_id'] : null;
        $account_number = !empty($_POST['account_number']) ? $_POST['account_number'] : null;
        $iban = !empty($_POST['iban']) ? $_POST['iban'] : null;
        
        $profilePhotoPath = null;
        $photoSaved = false;
        
        try {
            // Handle cropped photo from camera capture or cropper (base64 data)
            if (!empty($_POST['cropped_photo_data'])) {
                $uploadDir = __DIR__ . '/../../public/uploads/profiles/';
                
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $base64Data = $_POST['cropped_photo_data'];
                
                // Extract the base64 encoded image data
                if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
                    $imageType = $matches[1];
                    $base64Data = substr($base64Data, strpos($base64Data, ',') + 1);
                    $decodedImage = base64_decode($base64Data);
                    
                    if ($decodedImage !== false) {
                        $fileName = 'profile_' . $userId . '_' . time() . '.' . $imageType;
                        $targetPath = $uploadDir . $fileName;
                        
                        if (file_put_contents($targetPath, $decodedImage)) {
                            $profilePhotoPath = 'uploads/profiles/' . $fileName;
                            $photoSaved = true;
                        } else {
                            error_log("Failed to save profile photo for user $userId");
                        }
                    }
                }
            }
            // Handle regular profile photo upload (fallback if no cropped data)
            elseif (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK && $_FILES['profile_photo']['size'] > 0) {
                $uploadDir = __DIR__ . '/../../public/uploads/profiles/';
                
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $fileExtension = pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
                $fileName = 'profile_' . $userId . '_' . time() . '.' . $fileExtension;
                $targetPath = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $targetPath)) {
                    $profilePhotoPath = 'uploads/profiles/' . $fileName;
                    $photoSaved = true;
                } else {
                    error_log("Failed to move uploaded file for user $userId");
                }
            }

            $db = new Database();
            $conn = $db->connect();

            // Update users table (name and email)
            $sql = "UPDATE users SET name = :name, email = :email";
            $params = [
                ':name' => $name,
                ':email' => $email,
                ':user_id' => $userId
            ];

            // Handle Password Change
            if (!empty($_POST['new_password'])) {
                $currentPassword = $_POST['current_password'] ?? '';
                $newPassword = $_POST['new_password'];
                $confirmPassword = $_POST['confirm_password'] ?? '';

                // Verify confirmation match
                if ($newPassword !== $confirmPassword) {
                    $_SESSION['profile_error'] = 'A nova senha e a confirmação não coincidem.';
                    $this->redirect('/member/dashboard');
                    return;
                }

                // Verify current password
                $stmt = $conn->prepare("SELECT password FROM users WHERE id = :id");
                $stmt->execute([':id' => $userId]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && password_verify($currentPassword, $user['password'])) {
                    $sql .= ", password = :password";
                    $params[':password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                } else {
                    $_SESSION['profile_error'] = 'Senha atual incorreta.';
                    $this->redirect('/member/dashboard');
                    return;
                }
            }

            $sql .= " WHERE id = :user_id";
            
            $stmt = $conn->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();

            // Update members table
            if ($profilePhotoPath) {
                $stmt = $conn->prepare("UPDATE members SET category = :category, card_type = :card_type, phone = :phone, province = :province, municipality = :municipality, address = :address, bi = :bi, nip = :nip, military_rank = :military_rank, unit = :unit, bank_id = :bank_id, account_number = :account_number, iban = :iban, profile_photo = :profile_photo WHERE user_id = :user_id");
                $stmt->bindParam(':profile_photo', $profilePhotoPath);
            } else {
                $stmt = $conn->prepare("UPDATE members SET category = :category, card_type = :card_type, phone = :phone, province = :province, municipality = :municipality, address = :address, bi = :bi, nip = :nip, military_rank = :military_rank, unit = :unit, bank_id = :bank_id, account_number = :account_number, iban = :iban WHERE user_id = :user_id");
            }
            
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':card_type', $cardType);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':province', $province);
            $stmt->bindParam(':municipality', $municipality);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':bi', $bi);
            $stmt->bindParam(':nip', $nip);
            $stmt->bindParam(':military_rank', $military_rank);
            $stmt->bindParam(':unit', $unit);
            $stmt->bindParam(':bank_id', $bank_id);
            $stmt->bindParam(':account_number', $account_number);
            $stmt->bindParam(':iban', $iban);
            $stmt->bindParam(':user_id', $userId);

            if ($stmt->execute()) {
                // Update session name if changed
                $_SESSION['user_name'] = $name;
                
                // Set success message
                if ($photoSaved) {
                    $_SESSION['profile_success'] = 'Perfil e foto atualizados com sucesso!';
                } else {
                    $_SESSION['profile_success'] = 'Perfil atualizado com sucesso!';
                }
                
                $this->redirect('/member/dashboard');
            } else {
                $_SESSION['profile_error'] = 'Erro ao atualizar o perfil. Tente novamente.';
                $this->redirect('/member/dashboard');
            }
        } catch (\Exception $e) {
            error_log("Profile update error for user $userId: " . $e->getMessage());
            $_SESSION['profile_error'] = 'Erro ao processar a atualização. Tente novamente.';
            $this->redirect('/member/dashboard');
        }
    }

    public function payQuota()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Debug: Log that the method was called
        error_log("payQuota called - POST data: " . print_r($_POST, true));
        
        if (!isset($_SESSION['user_id'])) {
            error_log("payQuota: User not logged in");
            $this->redirect('/member/dashboard');
            return;
        }

        $userId = $_SESSION['user_id'];
        error_log("payQuota: User ID = " . $userId);
        
        $db = new Database();
        $conn = $db->connect();
        
        if (!$conn) {
            error_log("payQuota: Database connection failed");
            $this->redirect('/member/dashboard');
            return;
        }
        
        // Get member
        $stmt = $conn->prepare("SELECT id FROM members WHERE user_id = :id");
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
        $member = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$member) {
            error_log("payQuota: Member not found for user_id = " . $userId);
            $this->redirect('/member/dashboard');
            return;
        }
        
        error_log("payQuota: Member ID = " . $member['id']);

        $month = trim($_POST['month'] ?? '');
        $amount = floatval($_POST['amount'] ?? 0);
        $paymentMethod = $_POST['payment_method'] ?? 'multicaixa';
        
        error_log("payQuota: month=$month, amount=$amount, method=$paymentMethod");
        
        if (empty($month)) {
            error_log("payQuota: Empty month, redirecting");
            $this->redirect('/member/dashboard');
            return;
        }
        
        try {
            // Parse month and year from the month string (e.g., "Dezembro 2025")
            $parts = explode(' ', $month);
            $monthName = $parts[0] ?? '';
            $year = intval($parts[1] ?? date('Y'));
            
            error_log("payQuota: Parsed monthName=$monthName, year=$year");

            // Check if quota exists
            $stmt = $conn->prepare("SELECT id FROM member_quotas WHERE member_id = :member_id AND month = :month AND year = :year AND status = 'pending'");
            $stmt->execute([
                ':member_id' => $member['id'],
                ':month' => $monthName,
                ':year' => $year
            ]);
            $quota = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$quota) {
                error_log("payQuota: No pending quota found for member {$member['id']}, month $monthName, year $year");
                $_SESSION['payment_error'] = "Quota não encontrada ou já foi paga.";
                $this->redirect('/member/dashboard');
                return;
            }

            // Update member_quotas status to paid
            $stmt = $conn->prepare("
                UPDATE member_quotas 
                SET status = 'paid', paid_date = CURDATE() 
                WHERE member_id = :member_id AND month = :month AND year = :year AND status = 'pending'
            ");
            $stmt->execute([
                ':member_id' => $member['id'],
                ':month' => $monthName,
                ':year' => $year
            ]);
            
            $rowsUpdated = $stmt->rowCount();
            error_log("payQuota: member_quotas updated, rows affected = " . $rowsUpdated);
            
            // Insert payment record (always insert even if no quota was updated)
            $stmt = $conn->prepare("INSERT INTO payments (member_id, amount, month_paid, status, payment_method) VALUES (:member_id, :amount, :month, 'completed', :payment_method)");
            $stmt->execute([
                ':member_id' => $member['id'],
                ':amount' => $amount,
                ':month' => $month,
                ':payment_method' => $paymentMethod
            ]);
            
            error_log("payQuota: Payment inserted successfully");
            
            // Delete related notification
            $stmt = $conn->prepare("DELETE FROM notifications WHERE user_id = :member_id AND message LIKE :month_pattern");
            $monthPattern = "%{$monthName} {$year}%";
            $stmt->execute([
                ':member_id' => $member['id'],
                ':month_pattern' => $monthPattern
            ]);
            
            error_log("payQuota: Notifications cleaned up");
            
            // Set success message
            $_SESSION['payment_success'] = "Pagamento da cota de {$monthName} {$year} processado com sucesso!";
            
        } catch (\Exception $e) {
            error_log("payQuota ERROR: " . $e->getMessage());
            // Set error message in session
            $_SESSION['payment_error'] = "Não foi possível processar o pagamento. Por favor, verifique os dados e tente novamente.";
        }
        
        error_log("payQuota: Redirecting to dashboard");
        $this->redirect('/member/dashboard');
    }

    private function getCardStyle($category)
    {
        $category = strtolower($category);
        
        if (strpos($category, 'generais') !== false) {
            return 'gold';
        } elseif (strpos($category, 'superiores') !== false) {
            return 'silver';
        } elseif (strpos($category, 'capitães') !== false || strpos($category, 'subalternos') !== false) {
            return 'bronze';
        } else {
            return 'red';
        }
    }

    public function registrationForm()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        // Get member data
        $stmt = $conn->prepare("
            SELECT m.*, u.name, u.email
            FROM members m
            JOIN users u ON m.user_id = u.id
            WHERE m.user_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        $member = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$member) {
            $this->redirect('/member/dashboard');
            return;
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
        $quotaStmt->execute([':member_id' => $member['id']]);
        $quotaStats = $quotaStmt->fetch(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/member/registration_form.php';
    }
}
