<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class MessageController extends Controller
{
    public function inbox()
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

        // Fetch received messages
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

        // Count unread messages
        $stmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM messages WHERE receiver_id = :user_id AND is_read = 0");
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $unreadCount = $stmt->fetch(PDO::FETCH_ASSOC)['unread_count'];

        $this->view('member/messages/index', [
            'messages' => $messages,
            'unreadCount' => $unreadCount
        ]);
    }

    public function create()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        // Get admin users for recipient selection
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT id, name FROM users WHERE role = 'admin'");
        $stmt->execute();
        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->view('member/messages/create', ['admins' => $admins]);
    }

    public function store()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        $senderId = $_SESSION['user_id'];
        $receiverId = $_POST['receiver_id'];
        $subject = $_POST['subject'];
        $body = $_POST['body'];
        $attachmentPath = null;

        // Handle file upload
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/messages/';
            
            // Create directory if it doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . '_' . basename($_FILES['attachment']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetPath)) {
                $attachmentPath = 'uploads/messages/' . $fileName;
            }
        }

        $db = new Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("
            INSERT INTO messages (sender_id, receiver_id, subject, body, attachment_path) 
            VALUES (:sender_id, :receiver_id, :subject, :body, :attachment_path)
        ");
        $stmt->bindParam(':sender_id', $senderId);
        $stmt->bindParam(':receiver_id', $receiverId);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':body', $body);
        $stmt->bindParam(':attachment_path', $attachmentPath);

        if ($stmt->execute()) {
            $this->redirect('/member/messages');
        } else {
            echo "Error sending message.";
        }
    }

    public function show($id)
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

        // Fetch message
        $stmt = $conn->prepare("
            SELECT m.*, 
                   sender.name as sender_name, 
                   receiver.name as receiver_name 
            FROM messages m 
            JOIN users sender ON m.sender_id = sender.id 
            JOIN users receiver ON m.receiver_id = receiver.id 
            WHERE m.id = :id AND (m.sender_id = :user_id OR m.receiver_id = :user_id)
        ");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $message = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$message) {
            echo "Message not found.";
            return;
        }

        // Mark as read if receiver
        if ($message['receiver_id'] == $userId && !$message['is_read']) {
            $stmt = $conn->prepare("UPDATE messages SET is_read = 1 WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();
        }

        $this->view('member/messages/show', ['message' => $message]);
    }

    public function reply($id)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
            return;
        }

        $userId = $_SESSION['user_id'];
        $body = $_POST['body'];
        $attachmentPath = null;

        // Get original message
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT * FROM messages WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $originalMessage = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$originalMessage) {
            echo "Original message not found.";
            return;
        }

        // Determine receiver (the other person in the conversation - NOT always the sender!)
        $receiverId = ($originalMessage['sender_id'] == $userId) 
            ? $originalMessage['receiver_id'] 
            : $originalMessage['sender_id'];
        
        $subject = 'Re: ' . preg_replace('/^(Re: )+/', '', $originalMessage['subject']);
        
        // Get or create conversation_id
        $conversationId = $originalMessage['conversation_id'] ?? $originalMessage['id'];

        // Handle file upload
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/messages/';
            
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . '_' . basename($_FILES['attachment']['name']);
            $targetPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $targetPath)) {
                $attachmentPath = 'uploads/messages/' . $fileName;
            }
        }

        $stmt = $conn->prepare("
            INSERT INTO messages (parent_id, conversation_id, sender_id, receiver_id, subject, body, attachment, created_at) 
            VALUES (:parent_id, :conversation_id, :sender_id, :receiver_id, :subject, :body, :attachment, NOW())
        ");
        $stmt->bindParam(':parent_id', $id);
        $stmt->bindParam(':conversation_id', $conversationId);
        $stmt->bindParam(':sender_id', $userId);
        $stmt->bindParam(':receiver_id', $receiverId);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindParam(':body', $body);
        $stmt->bindParam(':attachment', $attachmentPath);

        if ($stmt->execute()) {
            $newMessageId = $conn->lastInsertId();
            
            // Get sender name for notification
            $stmt = $conn->prepare("SELECT name FROM users WHERE id = :id");
            $stmt->execute([':id' => $userId]);
            $sender = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Create notification for receiver
            $this->createMessageNotification($conn, $receiverId, $sender['name'], $subject, $newMessageId);
            
            // Redirect back to conversation
            $this->redirect('/member/messages/' . $conversationId);
        } else {
            echo "Error sending reply.";
        }
    }

    /**
     * Send message from dashboard (AJAX)
     */
    public function sendFromDashboard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $senderId = $_SESSION['user_id'];
        $subject = trim($_POST['subject'] ?? '');
        $body = trim($_POST['message'] ?? '');

        if (empty($subject) || empty($body)) {
            echo json_encode(['success' => false, 'message' => 'Preencha todos os campos']);
            return;
        }

        $db = new Database();
        $conn = $db->connect();

        // Get first admin user as receiver
        $stmt = $conn->prepare("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin) {
            echo json_encode(['success' => false, 'message' => 'Nenhum administrador encontrado']);
            return;
        }

        $receiverId = $admin['id'];
        
        // Handle file upload
        $attachmentPath = $this->handleAttachmentUpload();

        try {
            $stmt = $conn->prepare("
                INSERT INTO messages (sender_id, receiver_id, subject, body, attachment, created_at) 
                VALUES (:sender_id, :receiver_id, :subject, :body, :attachment, NOW())
            ");
            $stmt->execute([
                ':sender_id' => $senderId,
                ':receiver_id' => $receiverId,
                ':subject' => $subject,
                ':body' => $body,
                ':attachment' => $attachmentPath
            ]);

            $messageId = $conn->lastInsertId();
            
            // Set conversation_id to message id for new conversations
            $stmt = $conn->prepare("UPDATE messages SET conversation_id = :id WHERE id = :id");
            $stmt->execute([':id' => $messageId]);
            
            // Get sender name for notification
            $stmt = $conn->prepare("SELECT name FROM users WHERE id = :id");
            $stmt->execute([':id' => $senderId]);
            $sender = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Create notification for admin
            $this->createMessageNotification($conn, $receiverId, $sender['name'], $subject, $messageId);

            echo json_encode(['success' => true, 'message' => 'Mensagem enviada com sucesso!']);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao enviar mensagem: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Handle attachment upload
     */
    private function handleAttachmentUpload()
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
            // Silently fail if notifications table doesn't have the right structure
            error_log("Notification error: " . $e->getMessage());
        }
    }
    
    /**
     * Delete message notification after reply
     */
    private function deleteMessageNotification($conn, $userId, $conversationId)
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
     * Get conversation messages (AJAX)
     */
    public function getConversation($id)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        // Get all messages in conversation
        $stmt = $conn->prepare("
            SELECT m.*, u.name as sender_name 
            FROM messages m 
            JOIN users u ON m.sender_id = u.id 
            WHERE (m.id = :id OR m.conversation_id = :id) 
            AND (m.sender_id = :user_id OR m.receiver_id = :user_id)
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId
        ]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Mark messages as read
        $stmt = $conn->prepare("
            UPDATE messages SET is_read = 1 
            WHERE (id = :id OR conversation_id = :id) AND receiver_id = :user_id
        ");
        $stmt->execute([':id' => $id, ':user_id' => $userId]);

        echo json_encode(['success' => true, 'messages' => $messages]);
    }

    /**
     * Reply to message (AJAX)
     */
    public function replyAjax($id)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $body = trim($_POST['message'] ?? '');

        if (empty($body)) {
            echo json_encode(['success' => false, 'message' => 'A mensagem não pode estar vazia']);
            return;
        }

        $db = new Database();
        $conn = $db->connect();

        // Get original message
        $stmt = $conn->prepare("SELECT * FROM messages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $originalMessage = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$originalMessage) {
            echo json_encode(['success' => false, 'message' => 'Mensagem original não encontrada']);
            return;
        }

        // Determine receiver (the other person in the conversation)
        $receiverId = ($originalMessage['sender_id'] == $userId) 
            ? $originalMessage['receiver_id'] 
            : $originalMessage['sender_id'];
        
        $subject = 'Re: ' . preg_replace('/^(Re: )+/', '', $originalMessage['subject']);
        $conversationId = $originalMessage['conversation_id'] ?? $originalMessage['id'];
        
        // Handle file upload
        $attachmentPath = $this->handleAttachmentUpload();

        try {
            $stmt = $conn->prepare("
                INSERT INTO messages (parent_id, conversation_id, sender_id, receiver_id, subject, body, attachment, created_at) 
                VALUES (:parent_id, :conversation_id, :sender_id, :receiver_id, :subject, :body, :attachment, NOW())
            ");
            $stmt->execute([
                ':parent_id' => $id,
                ':conversation_id' => $conversationId,
                ':sender_id' => $userId,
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
            $newMessage = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Get sender name for notification
            $stmt = $conn->prepare("SELECT name FROM users WHERE id = :id");
            $stmt->execute([':id' => $userId]);
            $sender = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Create notification for receiver
            $this->createMessageNotification($conn, $receiverId, $sender['name'], $subject, $newMessageId);
            
            // Delete notifications for current user (they replied, so they've seen the messages)
            $this->deleteMessageNotification($conn, $userId, $conversationId);

            echo json_encode(['success' => true, 'message' => $newMessage]);
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao enviar resposta: ' . $e->getMessage()]);
        }
    }

    /**
     * Get user's messages list (AJAX)
     */
    public function getMessages()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Não autenticado']);
            return;
        }

        $userId = $_SESSION['user_id'];
        $db = new Database();
        $conn = $db->connect();

        // Get conversations (group by conversation_id, show latest message)
        $stmt = $conn->prepare("
            SELECT m.*, u.name as sender_name,
                   (SELECT COUNT(*) FROM messages m2 WHERE m2.conversation_id = COALESCE(m.conversation_id, m.id) AND m2.receiver_id = :user_id AND m2.is_read = 0) as unread_count
            FROM messages m
            JOIN users u ON m.sender_id = u.id
            WHERE (m.sender_id = :user_id OR m.receiver_id = :user_id)
            AND m.id = (
                SELECT MAX(m3.id) FROM messages m3 
                WHERE COALESCE(m3.conversation_id, m3.id) = COALESCE(m.conversation_id, m.id)
            )
            ORDER BY m.created_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode(['success' => true, 'messages' => $messages, 'userId' => $userId]);
    }
}
