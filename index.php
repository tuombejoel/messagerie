<?php
session_start();
require 'db_connect.php';

$is_logged_in = isset($_SESSION['email']);
$logged_in_user_email = $is_logged_in ? $_SESSION['email'] : '';
$logged_in_user_id = null;
$selected_conversation_id = isset($_GET['conv_id']) ? $_GET['conv_id'] : null;
$messages = [];
$conversation_partner_email = '';

if ($is_logged_in) {
    // Récupérer l'ID de l'utilisateur à partir de l'email de la session
    $sql_user_id = "SELECT id_util FROM utilisateurs WHERE email = '$logged_in_user_email'";
    $result_user_id = mysqli_query($conn, $sql_user_id);
    if ($result_user_id && mysqli_num_rows($result_user_id) > 0) {
        $user_row = mysqli_fetch_assoc($result_user_id);
        $logged_in_user_id = $user_row['id_util'];
    }

    // 1. Récupérer la liste des conversations de l'utilisateur avec le nombre de messages non lus
    $sql_conversations = "
        SELECT
            c.id,
            u1.email AS user1_email,
            u2.email AS user2_email,
            m.content AS last_message,
            m.created_at AS updated_at,
            (SELECT COUNT(*) FROM messages WHERE conversation_id = c.id AND sender_id != '$logged_in_user_id' AND is_read = 0) AS unread_count
        FROM conversations c
        JOIN utilisateurs u1 ON c.user1_id = u1.id_util
        JOIN utilisateurs u2 ON c.user2_id = u2.id_util
        LEFT JOIN (
            SELECT conversation_id, content, created_at
            FROM messages
            WHERE (conversation_id, created_at) IN (
                SELECT conversation_id, MAX(created_at)
                FROM messages
                GROUP BY conversation_id
            )
        ) m ON c.id = m.conversation_id
        WHERE u1.email = '$logged_in_user_email' OR u2.email = '$logged_in_user_email'
        ORDER BY unread_count DESC, m.created_at DESC
    ";

    $result_conversations = mysqli_query($conn, $sql_conversations);
    $conversations = [];
    if ($result_conversations) {
        while ($row = mysqli_fetch_assoc($result_conversations)) {
            $conversations[] = $row;
        }
        mysqli_free_result($result_conversations);
    }

    // 2. Si une conversation est sélectionnée, récupérer ses messages
    if ($selected_conversation_id) {
        $selected_conversation_id = mysqli_real_escape_string($conn, $selected_conversation_id);

        // Mettre à jour les messages comme lus pour l'utilisateur
        $sql_mark_as_read = "UPDATE messages SET is_read = 1 WHERE conversation_id = '$selected_conversation_id' AND sender_id != '$logged_in_user_id'";
        mysqli_query($conn, $sql_mark_as_read);

        $sql_messages = "
            SELECT
                m.content,
                m.sender_id,
                u1.email AS sender_email,
                m.created_at
            FROM messages m
            JOIN conversations c ON m.conversation_id = c.id
            JOIN utilisateurs u1 ON m.sender_id = u1.id_util
            WHERE m.conversation_id = '$selected_conversation_id'
            ORDER BY m.created_at ASC
        ";

        $result_messages = mysqli_query($conn, $sql_messages);
        if ($result_messages) {
            while ($row = mysqli_fetch_assoc($result_messages)) {
                $messages[] = $row;
            }
            mysqli_free_result($result_messages);
        }

        // Déterminer le partenaire de conversation pour l'affichage du titre
        foreach ($conversations as $conv) {
            if ($conv['id'] == $selected_conversation_id) {
                if ($conv['user1_email'] === $logged_in_user_email) {
                    $conversation_partner_email = $conv['user2_email'];
                } else {
                    $conversation_partner_email = $conv['user1_email'];
                }
                break;
            }
        }
    }
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messagerie Avancée</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
        }
        .message-bubble {
            border-radius: 1.25rem;
            max-width: 75%;
            padding: 0.75rem 1rem;
            margin-bottom: 0.5rem;
        }
        .message-sent {
            background-color: #3b82f6;
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 0.5rem;
        }
        .message-received {
            background-color: #e5e7eb;
            color: #1f2937;
            align-self: flex-start;
            border-bottom-left-radius: 0.5rem;
        }
        .conversation-item:hover {
            background-color: #e5e7eb;
            cursor: pointer;
        }
        .unread-message {
            font-weight: bold;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 flex items-center justify-center min-h-screen">

<?php if (!$is_logged_in): ?>
    <div id="login-container" class="w-full max-w-md bg-white rounded-xl shadow-lg p-8 transform transition-all duration-300">
        <h2 class="text-3xl font-bold text-center mb-6 text-gray-700">Connexion</h2>
        <form action="process_login.php" method="POST" class="space-y-4">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Adresse e-mail</label>
                <input type="email" id="email" name="email" required class="mt-1 block w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                <input type="password" id="password" name="password" required class="mt-1 block w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="pt-4">
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Se connecter
                </button>
            </div>
        </form>
    </div>

<?php else: ?>
    <div id="main-app-container" class="w-full max-w-5xl bg-white rounded-xl shadow-lg flex flex-col md:flex-row h-[90vh] overflow-hidden">
        
        <div id="inbox-column" class="flex-none w-full md:w-80 border-r border-gray-200 overflow-y-auto" style="min-width: 400px;">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-bold text-gray-700">Conversations</h2>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9.907 9.907 0 0112 15c2.478 0 4.755.772 6.679 2.195m-8.156-5.875a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                        </svg>
                        <span class="text-sm font-medium text-gray-600 truncate max-w-[100px]">
                            <?= htmlspecialchars($logged_in_user_email) ?>
                        </span>
                    </div>
                    <a href="logout.php" class="text-red-500 hover:text-red-700 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </a>
                </div>
            </div>
            
            <div id="inbox-list" class="flex-1 p-4 border-b border-gray-200 overflow-y-auto" style="max-height: 400px;">
                <?php if (empty($conversations)): ?>
                    <p class="text-center text-gray-500">Aucune conversation trouvée.</p>
                <?php else: ?>
                    <?php foreach ($conversations as $conv): ?>
                        <?php
                        $unread_class = ($conv['unread_count'] > 0) ? 'font-bold' : '';
                        ?>
                        <a href="?conv_id=<?= htmlspecialchars($conv['id']) ?>" class="block conversation-item p-4 border-b border-gray-200 flex items-center space-x-4 <?= $unread_class ?>">
                            <div class="flex-none w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
                                <?= htmlspecialchars(strtoupper(substr($conv['user1_email'] === $logged_in_user_email ? $conv['user2_email'] : $conv['user1_email'], 0, 1))) ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold truncate">
                                    <?php
                                    if ($conv['user1_email'] === $logged_in_user_email) {
                                        echo htmlspecialchars($conv['user2_email']);
                                    } else {
                                        echo htmlspecialchars($conv['user1_email']);
                                    }
                                    ?>
                                </h4>
                                <p class="text-sm text-gray-500 truncate <?= $unread_class ?>">
                                    <?= htmlspecialchars($conv['last_message']) ?>
                                </p>
                            </div>
                            <div class="flex-none text-xs text-gray-400 flex items-center">
                                <?= htmlspecialchars(date('H:i', strtotime($conv['updated_at']))) ?>
                                <?php if ($conv['unread_count'] > 0): ?>
                                    <span class="ml-2 bg-blue-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                        <?= htmlspecialchars($conv['unread_count']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="p-4">
                <button id="new-message-btn" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    démarrer une nouvelle conversation
                </button>
            </div>
        </div>

        <div id="content-column" class="flex-1 p-4 flex flex-col bg-gray-50">
            <?php if ($selected_conversation_id === null): ?>
                <div id="default-view" class="h-full flex flex-col justify-center items-center text-center text-gray-500">
                    <p>Sélectionnez une conversation ou commencez-en une nouvelle.</p>
                </div>
            <?php else: ?>
                <div id="conversation-view" class="h-full flex flex-col">
                    <div class="p-4 border-b border-gray-200 bg-white">
                        <h3 id="conversation-title" class="text-xl font-semibold"><?= htmlspecialchars($conversation_partner_email) ?></h3>
                    </div>
                    <div id="messages-list" class="flex-1 overflow-y-auto p-4 flex flex-col space-y-2">
                        <?php if (empty($messages)): ?>
                            <p class="text-center text-gray-500">Aucun message dans cette conversation.</p>
                        <?php else: ?>
                            <?php foreach ($messages as $msg): ?>
                                <?php
                                $is_sent = ($msg['sender_email'] === $logged_in_user_email);
                                ?>
                                <div class="message-bubble <?= $is_sent ? 'message-sent self-end' : 'message-received self-start' ?>">
                                    <?= htmlspecialchars($msg['content']) ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="p-4 border-t border-gray-200">
                        <form id="send-message-form" class="flex items-center space-x-2">
                            <input type="hidden" id="conversation-id" value="<?= htmlspecialchars($selected_conversation_id) ?>">
                            <input type="text" id="message-content" name="content" placeholder="Écrire un message..." required class="flex-1 px-4 py-2 bg-gray-100 rounded-full border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                            <button type="submit" class="p-2 bg-blue-600 rounded-full text-white hover:bg-blue-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 transform rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div id="new-conversation-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-sm p-6">
            <div class="flex justify-between items-center border-b pb-3 mb-4">
                <h3 class="text-xl font-bold">Nouvelle conversation</h3>
                <button id="close-modal-btn" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <div id="users-list" class="space-y-2 max-h-64 overflow-y-auto">
                <p class="text-center text-gray-500">Chargement des utilisateurs...</p>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sendMessageForm = document.getElementById('send-message-form');
        const messagesList = document.getElementById('messages-list');
        const messageContentInput = document.getElementById('message-content');
        const conversationIdInput = document.getElementById('conversation-id');
        const loggedInUserId = <?= json_encode($logged_in_user_id) ?>;

        // Modal elements
        const newConversationBtn = document.getElementById('new-message-btn');
        const newConversationModal = document.getElementById('new-conversation-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');
        const usersListDiv = document.getElementById('users-list');

        if (sendMessageForm) {
            sendMessageForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const content = messageContentInput.value.trim();
                const conversationId = conversationIdInput.value;

                if (!content || !conversationId || !loggedInUserId) {
                    return;
                }

                const formData = new FormData();
                formData.append('action', 'send_message');
                formData.append('conversation_id', conversationId);
                formData.append('content', content);
                formData.append('sender_id', loggedInUserId);

                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();

                    if (result.success) {
                        const messageBubble = document.createElement('div');
                        messageBubble.className = 'message-bubble message-sent self-end';
                        messageBubble.textContent = content;
                        messagesList.appendChild(messageBubble);

                        messageContentInput.value = '';
                        messagesList.scrollTop = messagesList.scrollHeight;
                    } else {
                        alert("Erreur lors de l'envoi du message.");
                    }
                } catch (error) {
                    console.error('Erreur:', error);
                    alert("Erreur de connexion au serveur.");
                }
            });
        }

        // Nouvelle logique de conversation
        if (newConversationBtn) {
            newConversationBtn.addEventListener('click', async () => {
                newConversationModal.classList.remove('hidden');
                usersListDiv.innerHTML = '<p class="text-center text-gray-500">Chargement des utilisateurs...</p>';

                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: new URLSearchParams('action=fetch_users')
                    });
                    const result = await response.json();

                    if (result.success && result.users.length > 0) {
                        usersListDiv.innerHTML = ''; // Efface le message de chargement
                        result.users.forEach(user => {
                            const userItem = document.createElement('div');
                            userItem.className = 'p-3 border-b border-gray-200 hover:bg-gray-100 cursor-pointer';
                            userItem.innerHTML = `<h4 class="font-semibold">${user.email}</h4>`;
                            userItem.dataset.userId = user.id_util;
                            usersListDiv.appendChild(userItem);
                        });

                        // Ajoute les écouteurs de clic pour chaque utilisateur
                        usersListDiv.querySelectorAll('[data-user-id]').forEach(item => {
                            item.addEventListener('click', async () => {
                                const recipientId = item.dataset.userId;
                                const formData = new FormData();
                                formData.append('action', 'start_conversation');
                                formData.append('recipient_id', recipientId);

                                try {
                                    const convResponse = await fetch('api.php', {
                                        method: 'POST',
                                        body: formData
                                    });
                                    const convResult = await convResponse.json();

                                    if (convResult.success) {
                                        window.location.href = `index.php?conv_id=${convResult.conversation_id}`;
                                    } else {
                                        alert("Erreur lors de la création de la conversation.");
                                    }
                                } catch (error) {
                                    console.error('Erreur:', error);
                                    alert("Erreur de connexion au serveur.");
                                }
                            });
                        });
                    } else {
                        usersListDiv.innerHTML = '<p class="text-center text-gray-500">Aucun autre utilisateur trouvé.</p>';
                    }
                } catch (error) {
                    console.error('Erreur:', error);
                    usersListDiv.innerHTML = '<p class="text-center text-red-500">Erreur de chargement des utilisateurs.</p>';
                }
            });
        }

        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', () => {
                newConversationModal.classList.add('hidden');
            });
        }
    });
</script>
</body>
</html>