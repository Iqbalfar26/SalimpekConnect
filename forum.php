<?php
require 'config/auth_check.php';
require 'config/db.php';
requireLogin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { die("Error: Invalid Village ID."); }
$desa_id = intval($_GET['id']);

try {
    // Fetch village data
    $stmt_desa = $pdo->prepare("SELECT nama_desa FROM desa WHERE id = ?");
    $stmt_desa->execute([$desa_id]);
    $desa = $stmt_desa->fetch();
    if (!$desa) { die("Error: Village not found."); }

    // Fetch all forum messages for this village
    $stmt_messages = $pdo->prepare("SELECT * FROM forum_messages WHERE id_desa = ? ORDER BY created_at ASC");
    $stmt_messages->execute([$desa_id]);
    $messages = $stmt_messages->fetchAll();

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$current_user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Diskusi - <?php echo htmlspecialchars($desa['nama_desa']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <style>
        .chat-bubble-user { background-color: #F97316; color: white; } /* Orange */
        .chat-bubble-other { background-color: #00A383; color: white; } /* Green */
    </style>
</head>
<body class="bg-gray-100">

    <div class="flex flex-col h-screen max-w-lg mx-auto bg-white border-x border-gray-200">
        <!-- Header -->
        <header class="bg-white border-b p-4 flex items-center sticky top-0 z-10">
            <a href="dashboard.php?id=<?php echo $desa_id; ?>" class="text-gray-600 mr-4 text-2xl">&larr;</a>
            <div>
                <h1 class="text-lg font-bold">Forum Diskusi</h1>
                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($desa['nama_desa']); ?></p>
            </div>
        </header>

        <!-- Chat Area -->
        <main id="chat-area" class="flex-1 overflow-y-auto p-4 space-y-4">
            
            <!-- THIS IS THE MAIN FIX: Check if messages exist -->
            <?php if (count($messages) > 0): ?>
                <?php foreach ($messages as $msg): ?>
                    <?php
                        $is_user = ($msg['id_user'] == $current_user_id);
                        $bubble_class = $is_user ? 'chat-bubble-user rounded-br-sm' : 'chat-bubble-other rounded-bl-sm';
                        $align_class = $is_user ? 'justify-end' : 'justify-start';
                    ?>
                    <div class="flex <?php echo $align_class; ?>">
                        <div class="max-w-xs md:max-w-md">
                            <?php if (!$is_user): ?>
                                <p class="text-xs text-gray-500 mb-1 font-semibold"><?php echo htmlspecialchars($msg['user_name']); ?></p>
                            <?php endif; ?>
                            <div class="px-4 py-2 rounded-2xl <?php echo $bubble_class; ?> shadow-md">
                                <p><?php echo htmlspecialchars($msg['message']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Show this message if the chat is empty -->
                <div class="text-center text-gray-500 py-16">
                    <ion-icon name="chatbubbles-outline" class="text-5xl mb-2"></ion-icon>
                    <p class="font-semibold">Belum ada pesan.</p>
                    <p class="text-sm">Jadilah yang pertama memulai diskusi!</p>
                </div>
            <?php endif; ?>
            
            <!-- Empty element for auto-scrolling -->
            <div id="chat-end"></div>
        </main>

        <!-- Message Input -->
        <footer class="bg-white border-t p-4">
            <form action="proses_kirim_pesan.php" method="POST" class="flex items-center space-x-2">
                <input type="hidden" name="id_desa" value="<?php echo $desa_id; ?>">
                <input type="text" name="message" class="w-full bg-gray-100 border-none rounded-full py-2 px-4 focus:ring-2 focus:ring-green-500" placeholder="Ketik pesan..." required autocomplete="off">
                <button type="submit" class="bg-green-500 text-white p-2 rounded-full hover:bg-green-600 transition">
                    <ion-icon name="send" class="text-xl"></ion-icon>
                </button>
            </form>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('chat-end').scrollIntoView();
            // Auto-refresh the page every 30 seconds to see new messages
            setTimeout(() => { window.location.reload(); }, 30000);
        });
    </script>
</body>
</html>