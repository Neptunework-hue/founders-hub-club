<?php
require_once 'auth.php';
requireAdmin();
require_once '../founders-hub-club/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin_panel.php?section=dashboard&error=Invalid+request');
    exit();
}

$user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
$action = $_POST['action'] ?? '';
$role = $_POST['role'] ?? '';

if (!$user_id || !in_array($action, ['approve', 'reject', 'delete']) || !in_array($role, ['entrepreneur', 'investor'])) {
    header('Location: admin_panel.php?section=dashboard&error=Invalid+input');
    exit();
}

try {
    if ($action === 'delete') {
        if ($role === 'entrepreneur') {
            // Delete entrepreneur files
            $files = $pdo->prepare("SELECT pitch_deck_file, income_proof_file, marketing_budget_file FROM startups WHERE user_id = ?");
            $files->execute([$user_id]);
            $fileRow = $files->fetch();
            
            if ($fileRow) {
                $uploadDir = __DIR__ . '/../founders-hub-club/uploads/entrepreneurs/';
                foreach (['pitch_deck_file', 'income_proof_file', 'marketing_budget_file'] as $fileKey) {
                    if (!empty($fileRow[$fileKey])) {
                        $filePath = $uploadDir . $fileRow[$fileKey];
                        if (file_exists($filePath)) @unlink($filePath);
                    }
                }
            }
            
            $pdo->prepare('DELETE FROM startups WHERE user_id = ?')->execute([$user_id]);
            $pdo->prepare('DELETE FROM users WHERE id = ? AND role = ?')->execute([$user_id, 'entrepreneur']);
        } else if ($role === 'investor') {
            // Delete investor files
            $files = $pdo->prepare("SELECT proof_funds_file, declaration_file FROM investors WHERE user_id = ?");
            $files->execute([$user_id]);
            $fileRow = $files->fetch();
            
            if ($fileRow) {
                $uploadDir = __DIR__ . '/../founders-hub-club/uploads/investors/';
                foreach (['proof_funds_file', 'declaration_file'] as $fileKey) {
                    if (!empty($fileRow[$fileKey])) {
                        $filePath = $uploadDir . $fileRow[$fileKey];
                        if (file_exists($filePath)) @unlink($filePath);
                    }
                }
            }
            
            $pdo->prepare('DELETE FROM investors WHERE user_id = ?')->execute([$user_id]);
            $pdo->prepare('DELETE FROM users WHERE id = ? AND role = ?')->execute([$user_id, 'investor']);
        }
        header('Location: admin_panel.php?section=' . $role . '_mgmt&success=Account+deleted');
        exit();
    } else {
        $status = $action === 'approve' ? 'approved' : 'rejected';
        if ($role === 'entrepreneur') {
            $stmt = $pdo->prepare('UPDATE users SET status = ? WHERE id = ? AND role = ?');
            $stmt->execute([$status, $user_id, 'entrepreneur']);
            $stmt = $pdo->prepare('UPDATE startups SET status = ? WHERE user_id = ?');
            $stmt->execute([$status, $user_id]);
        } else if ($role === 'investor') {
            $stmt = $pdo->prepare('UPDATE users SET status = ? WHERE id = ? AND role = ?');
            $stmt->execute([$status, $user_id, 'investor']);
            $stmt = $pdo->prepare('UPDATE investors SET status = ? WHERE user_id = ?');
            $stmt->execute([$status, $user_id]);
        }
        header('Location: admin_panel.php?section=' . $role . '_mgmt&success=User+' . $status);
        exit();
    }
} catch (Exception $e) {
    header('Location: admin_panel.php?section=' . $role . '_mgmt&error=Action+failed');
    exit();
}
?>