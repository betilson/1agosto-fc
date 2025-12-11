<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class NotificationController extends Controller
{
    public function index()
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

        // Fetch notifications
        $stmt = $conn->prepare("
            SELECT * FROM notifications 
            WHERE user_id = :user_id 
            ORDER BY created_at DESC
        ");
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Count unread notifications
        $stmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM notifications WHERE user_id = :user_id AND is_read = 0");
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $unreadCount = $stmt->fetch(PDO::FETCH_ASSOC)['unread_count'];

        $this->view('member/notifications/index', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount
        ]);
    }

    public function markAsRead($id)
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

        $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :user_id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        $this->redirect('/member/notifications');
    }

    // AJAX endpoint for real-time notification count
    public function getUnreadCount()
    {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'count' => 0]);
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        // Count unread notifications
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = :user_id AND is_read = 0");
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $notifCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        // Count unread messages
        $msgStmt = $conn->prepare("
            SELECT COUNT(*) as count FROM messages 
            WHERE receiver_id = :user_id AND is_read = 0
        ");
        $msgStmt->bindParam(':user_id', $userId);
        $msgStmt->execute();
        $msgCount = $msgStmt->fetch(PDO::FETCH_ASSOC)['count'];

        // Get recent notifications for dropdown
        $recentStmt = $conn->prepare("
            SELECT id, title, message, type, reference_id, is_read, created_at 
            FROM notifications 
            WHERE user_id = :user_id 
            ORDER BY created_at DESC 
            LIMIT 5
        ");
        $recentStmt->bindParam(':user_id', $userId);
        $recentStmt->execute();
        $recentNotifications = $recentStmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'notificationCount' => (int)$notifCount,
            'messageCount' => (int)$msgCount,
            'totalCount' => (int)$notifCount + (int)$msgCount,
            'notifications' => $recentNotifications
        ]);
    }
}
