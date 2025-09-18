<?php
session_start();
header('Content-Type: application/json');
require 'db_connect.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if (!isset($_SESSION['email'])) {
        echo json_encode(['success' => false, 'message' => 'Non authentifié.']);
        exit();
    }

    $logged_in_user_email = $_SESSION['email'];
    $sql_user_id = "SELECT id_util FROM utilisateurs WHERE email = ?";
    $stmt = $conn->prepare($sql_user_id);
    $stmt->bind_param("s", $logged_in_user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $logged_in_user_id = $user['id_util'];
    $stmt->close();

    if ($action === 'send_message') {
        if (isset($_POST['conversation_id'], $_POST['content'])) {
            $conversation_id = intval($_POST['conversation_id']);
            $content = $_POST['content'];
            $created_at = date('Y-m-d H:i:s');

            $stmt = $conn->prepare("INSERT INTO messages (conversation_id, sender_id, content, created_at) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiss", $conversation_id, $logged_in_user_id, $content, $created_at);

            if ($stmt->execute()) {
                $response['success'] = true;
                $response['message'] = 'Message envoyé avec succès.';
            } else {
                $response['message'] = 'Erreur d\'exécution de la requête : ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $response['message'] = 'Données manquantes pour l\'envoi du message.';
        }

    } elseif ($action === 'fetch_users') {
        // Nouvelle action : récupérer tous les utilisateurs sauf l'utilisateur connecté
        $stmt = $conn->prepare("SELECT id_util, email FROM utilisateurs WHERE id_util != ?");
        $stmt->bind_param("i", $logged_in_user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        $response['success'] = true;
        $response['users'] = $users;
        $stmt->close();

    } elseif ($action === 'start_conversation') {
        // Nouvelle action : démarrer une nouvelle conversation
        if (isset($_POST['recipient_id'])) {
            $recipient_id = intval($_POST['recipient_id']);

            // Vérifier si une conversation existe déjà
            $stmt = $conn->prepare("
                SELECT id FROM conversations
                WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)
            ");
            $stmt->bind_param("iiii", $logged_in_user_id, $recipient_id, $recipient_id, $logged_in_user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                // La conversation existe, renvoyer son ID
                $conversation = $result->fetch_assoc();
                $response['success'] = true;
                $response['conversation_id'] = $conversation['id'];
                $response['message'] = 'Conversation existante.';
            } else {
                // Créer une nouvelle conversation
                $stmt_insert = $conn->prepare("INSERT INTO conversations (user1_id, user2_id) VALUES (?, ?)");
                $stmt_insert->bind_param("ii", $logged_in_user_id, $recipient_id);

                if ($stmt_insert->execute()) {
                    $response['success'] = true;
                    $response['conversation_id'] = $conn->insert_id;
                    $response['message'] = 'Nouvelle conversation créée.';
                } else {
                    $response['message'] = 'Erreur lors de la création de la conversation.';
                }
                $stmt_insert->close();
            }
            $stmt->close();
        } else {
            $response['message'] = 'ID du destinataire manquant.';
        }
    }
} else {
    $response['message'] = 'Requête invalide.';
}

echo json_encode($response);
mysqli_close($conn);
?>