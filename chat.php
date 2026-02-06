<?php
session_start();

// Redirection si non connecté
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="fr">
<head id="head">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bienvenue sur SchoolCraft, votre plateforme dédiée à Minecraft et à ses serveurs. Explorez, téléchargez et connectez-vous avec notre communauté.">
    <title>Schoolife - Chat</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/jpg" href="img/logo.png">
    <style>
        /* ===== Chat CSS amélioré ===== */
        #chat-container {
            max-width: 1200px;          /* conteneur plus large */
            margin: 30px auto;
            background: rgba(34,34,34,0.93);
            padding: 30px;              /* plus d'espace intérieur */
            border-radius: 12px;
            box-shadow: 0 6px 24px rgba(255,152,0,0.13);
            border: 2px solid #ff9800;
            color: #fff;
        }

        #chat-container h2 {
            color: #ff9800;
            margin-bottom: 18px;
            text-align: center;
        }

        #messages {
            height: 600px;              /* plus de hauteur pour afficher plus de messages */
            overflow-y: auto;
            border: 1px solid rgba(255,255,255,0.15);
            padding: 16px;
            border-radius: 8px;
            background: #222;
            font-size: 16px;            /* texte plus lisible */
        }

        .msg { margin-bottom: 14px; }
        .meta { font-size: 13px; color: #ccc; margin-bottom: 6px; }

        .bubble {
            display: inline-block;
            padding: 12px 18px;         /* bulles plus grandes */
            border-radius: 8px;
            max-width: 80%;             /* bulles plus larges */
            word-wrap: break-word;
            font-size: 15px;            /* texte plus grand */
            color: #fff;
        }

        #chatForm { display: flex; gap: 8px; margin-top: 16px; }

        #chatForm textarea {
            flex: 1;
            resize: vertical;
            height: 70px;               /* zone de saisie plus haute */
            padding: 12px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.15);
            background: #333;
            color: #fff;
            font-size: 16px;
        }

        #chatForm button {
            padding: 12px 20px;         /* bouton plus grand */
            border-radius: 8px;
            border: none;
            background: #ff9800;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }

        #chatForm button:hover {
            background: #e68900;
            transform: scale(1.05);
        }

    </style>
</head>
<body id="body" class="background-image">
    <header>
        <nav class="navbar" aria-label="Navigation principale">
            <ul class="navbar-list">
                <li class="navbar-item"><a href="home.php" class="navbar-link">Shoolife</a></li>
                <li class="navbar-item"><a href="chat.php" class="navbar-link" aria-current="page">chat</a></li>
                <li class="navbar-item"><a href="email.php" class="navbar-link">email</a></li>
                <li class="navbar-item"><a href="contact.php" class="navbar-link">Contact</a></li>
                <li class="navbar-item navbar-logout">
                    <a href="php/logout.php" class="navbar-link logout-btn">Déconnexion</a>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Bienvenue sur Schoolife chat, <?= htmlspecialchars($username) ?> !</h1>
        </section>

        <!-- ======================== CHAT ======================== -->
        <section id="chat-container">
            <h2>Chat en ligne</h2>
            <div id="messages" aria-live="polite"></div>

            <form id="chatForm" onsubmit="return false;">
                <textarea id="message" placeholder="Écris ton message..." maxlength="2000"></textarea>
                <button id="sendBtn">Envoyer</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Schoolife. Tous droits réservés.</p>
    </footer>

    <script>
    const username = <?= json_encode($username) ?>;
    const messagesEl = document.getElementById('messages');
    const messageEl = document.getElementById('message');
    const sendBtn = document.getElementById('sendBtn');

    // Génère une couleur unique pour chaque utilisateur
    function getColor(username) {
        let hash = 0;
        for (let i = 0; i < username.length; i++) {
            hash = username.charCodeAt(i) + ((hash << 5) - hash);
        }
        const hue = hash % 360;
        return `hsl(${hue}, 70%, 50%)`;
    }

    async function fetchMessages() {
        try {
            const res = await fetch('txt/messages.json?t=' + Date.now());
            if (!res.ok) return;
            const messages = await res.json();
            messagesEl.innerHTML = '';
            for (const m of messages) {
                const div = document.createElement('div');
                div.className = 'msg';
                const meta = document.createElement('div');
                meta.className = 'meta';
                meta.textContent = `${m.username} • ${m.created_at}`;

                const bubble = document.createElement('div');
                bubble.className = 'bubble';
                bubble.innerHTML = m.message.replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/\n/g,"<br>");
                bubble.style.backgroundColor = getColor(m.username); // couleur unique

                div.appendChild(meta);
                div.appendChild(bubble);
                messagesEl.appendChild(div);
            }
            messagesEl.scrollTop = messagesEl.scrollHeight;
        } catch (err) {
            console.error(err);
        }
    }

    async function sendMessage() {
        const text = messageEl.value.trim();
        if (!text) return;

        try {
            const res = await fetch('php/post_message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text, username })
            });
            const data = await res.json();
            if (data.success) {
                messageEl.value = '';
                fetchMessages();
            } else {
                alert(data.error || 'Erreur lors de l\'envoi du message.');
            }
        } catch (err) {
            console.error(err);
        }
    }

    sendBtn.addEventListener('click', sendMessage);
    messageEl.addEventListener('keydown', function(e){
        if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) sendMessage();
    });

    // Fetch initial + mise à jour toutes les 2s
    fetchMessages();
    setInterval(fetchMessages, 2000);
    </script>
</body>
</html>
