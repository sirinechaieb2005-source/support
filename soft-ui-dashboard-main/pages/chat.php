<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: login.php");
    exit;
}

$ticket_id = $_GET['id'] ?? null;
if (!$ticket_id || !is_numeric($ticket_id)) {
    header("Location: tickets.php");
    exit;
}

include '../config.php';

// Charger le ticket
$stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ?");
$stmt->execute([$ticket_id]);
$ticket = $stmt->fetch();

if (!$ticket) {
    header("Location: tickets.php");
    exit;
}

// Charger les messages
$stmt = $pdo->prepare("SELECT * FROM messages WHERE ticket_id = ? ORDER BY created_at ASC");
$stmt->execute([$ticket_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Gérer l'assignation
if ($_POST && isset($_POST['assign_agent'])) {
    $assigned_to = $_POST['assigned_to'] === '1' ? 1 : null;
    $stmt = $pdo->prepare("UPDATE tickets SET assigned_to = ? WHERE id = ?");
    $stmt->execute([$assigned_to, $ticket_id]);
    header("Location: chat.php?id=" . $ticket_id);
    exit;
}

// Gérer l'envoi de message
if ($_POST && isset($_POST['send_message'])) {
    $content = trim($_POST['content'] ?? '');
    if (!empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO messages (ticket_id, sender, content) VALUES (?, 'agent', ?)");
        $stmt->execute([$ticket_id, $content]);
        header("Location: chat.php?id=" . $ticket_id);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>Ticket #<?= htmlspecialchars($ticket['id']) ?> - Helpdesk PRO</title>
  <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/soft-ui-dashboard.css?v=1.1.0" rel="stylesheet" />
</head>
<body class="g-sidenav-show bg-gray-100">

  <!-- Sidebar -->
  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3" id="sidenav-main">
    <div class="sidenav-header">
      <a class="navbar-brand m-0" href="dashboard.php">
        <img src="../assets/img/logo-ct-dark.png" class="navbar-brand-img h-100" alt="logo">
        <span class="ms-1 font-weight-bold">Helpdesk PRO</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="dashboard.php">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <svg width="12px" height="12px" viewBox="0 0 45 40" version="1.1" xmlns="http://www.w3.org/2000/svg">
                <path class="color-background opacity-6" d="M46.7199583,10.7414583 L40.8449583,0.949791667 C40.4909749,0.360605034 39.8540131,0 39.1666667,0 L7.83333333,0 C7.1459869,0 6.50902508,0.360605034 6.15504167,0.949791667 L0.280041667,10.7414583 C0.0969176761,11.0460037 -1.23209662e-05,11.3946378 -1.23209662e-05,11.75 C-0.00758042603,16.0663731 3.48367543,19.5725301 7.80004167,19.5833333 L7.81570833,19.5833333 C9.75003686,19.5882688 11.6168794,18.8726691 13.0522917,17.5760417 C16.0171492,20.2556967 20.5292675,20.2556967 23.494125,17.5760417 C26.4604562,20.2616016 30.9794188,20.2616016 33.94575,17.5760417 C36.2421905,19.6477597 39.5441143,20.1708521 42.3684437,18.9103691 C45.1927731,17.649886 47.0084685,14.8428276 47.0000295,11.75 C47.0000295,11.3946378 46.9030823,11.0460037 46.7199583,10.7414583 Z"></path>
                <path class="color-background" d="M39.198,22.4912623 C37.3776246,22.4928106 35.5817531,22.0149171 33.951625,21.0951667 L33.92225,21.1107282 C31.1430221,22.6838032 27.9255001,22.9318916 24.9844167,21.7998837 C24.4750389,21.605469 23.9777983,21.3722567 23.4960833,21.1018359 L23.4745417,21.1129513 C20.6961809,22.6871153 17.4786145,22.9344611 14.5386667,21.7998837 C14.029926,21.6054643 13.533337,21.3722507 13.0522917,21.1018359 C11.4250962,22.0190609 9.63246555,22.4947009 7.81570833,22.4912623 C7.16510551,22.4842162 6.51607673,22.4173045 5.875,22.2911849 L5.875,44.7220845 C5.875,45.9498589 6.7517757,46.9451667 7.83333333,46.9451667 L19.5833333,46.9451667 L19.5833333,33.6066734 L27.4166667,33.6066734 L27.4166667,46.9451667 L39.1666667,46.9451667 C40.2482243,46.9451667 41.125,45.9498589 41.125,44.7220845 L41.125,22.2822926 C40.4887822,22.4116582 39.8442868,22.4815492 39.198,22.4912623 Z"></path>
              </svg>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tickets.php">
            <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <svg width="12px" height="12px" viewBox="0 0 42 42" version="1.1" xmlns="http://www.w3.org/2000/svg">
                <path class="color-background opacity-6" d="M12.25,17.5 L8.75,17.5 L8.75,1.75 C8.75,0.78225 9.53225,0 10.5,0 L31.5,0 C32.46775,0 33.25,0.78225 33.25,1.75 L33.25,12.25 L29.75,12.25 L29.75,3.5 L12.25,3.5 L12.25,17.5 Z"></path>
                <path class="color-background" d="M40.25,14 L24.5,14 C23.53225,14 22.75,14.78225 22.75,15.75 L22.75,38.5 L19.25,38.5 L19.25,22.75 C19.25,21.78225 18.46775,21 17.5,21 L1.75,21 C0.78225,21 0,21.78225 0,22.75 L0,40.25 C0,41.21775 0.78225,42 1.75,42 L40.25,42 C41.21775,42 42,41.21775 42,40.25 L42,15.75 C42,14.78225 41.21775,14 40.25,14 Z M12.25,36.75 L7,36.75 L7,33.25 L12.25,33.25 L12.25,36.75 Z M12.25,29.75 L7,29.75 L7,26.25 L12.25,26.25 L12.25,29.75 Z M35,36.75 L29.75,36.75 L29.75,33.25 L35,33.25 L35,36.75 Z M35,29.75 L29.75,29.75 L29.75,26.25 L35,26.25 L35,29.75 Z M35,22.75 L29.75,22.75 L29.75,19.25 L35,19.25 L35,22.75 Z"></path>
              </svg>
            </div>
            <span class="nav-link-text ms-1">Tickets</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <a class="nav-link text-white" href="login.php?logout=1">
            <div class="icon icon-shape icon-sm bg-gradient-danger text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fas fa-sign-out-alt text-white"></i>
            </div>
            <span class="nav-link-text ms-1">Déconnexion</span>
          </a>
        </li>
      </ul>
    </div>
  </aside>

  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="tickets.php">Tickets</a></li>
            <li class="breadcrumb-item text-sm text-dark active">Ticket #<?= htmlspecialchars($ticket['id']) ?></li>
          </ol>
          <h6 class="font-weight-bolder mb-0">Conversation</h6>
        </nav>
      </div>
    </nav>

    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
              <div>
                <h6><?= htmlspecialchars($ticket['title']) ?></h6>
                <p class="text-sm text-muted mb-0">
                  <span class="badge <?= 
                    $ticket['priority'] == 'urgent' ? 'bg-gradient-danger' : 
                    ($ticket['priority'] == 'normal' ? 'bg-gradient-warning' : 'bg-gradient-info') 
                  ?>">
                    <?= htmlspecialchars($ticket['priority']) ?>
                  </span>
                  •
                  <span class="badge <?= 
                    $ticket['status'] == 'en attente' ? 'bg-gradient-secondary' : 
                    ($ticket['status'] == 'en cours' ? 'bg-gradient-primary' : 'bg-gradient-success') 
                  ?>">
                    <?= htmlspecialchars($ticket['status']) ?>
                  </span>
                </p>
              </div>
              <!-- Formulaire d'assignation -->
              <form method="POST" class="d-flex align-items-center">
                <input type="hidden" name="assign_agent" value="1">
                <select name="assigned_to" class="form-select form-select-sm me-2" style="width: auto;" onchange="this.form.submit()">
                  <option value="">Non assigné</option>
                  <option value="1" <?= ($ticket['assigned_to'] == 1) ? 'selected' : '' ?>>Admin Principal</option>
                </select>
              </form>
            </div>
            <div class="card-body">
              <p><strong>Description :</strong><br><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
            </div>
          </div>

          <!-- Historique des messages -->
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Historique</h6>
            </div>
            <div class="card-body">
              <?php if ($messages): ?>
                <?php foreach ($messages as $msg): ?>
                  <div class="d-flex mb-3">
                    <div class="avatar avatar-sm me-3">
                      <i class="fas fa-<?= $msg['sender'] == 'agent' ? 'user-tie' : 'user' ?> text-lg"></i>
                    </div>
                    <div class="flex-grow-1">
                      <span class="text-sm font-weight-bold"><?= $msg['sender'] == 'agent' ? 'Agent' : 'Utilisateur' ?></span>
                      <p class="text-sm text-muted mb-1"><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></p>
                      <p class="mb-0"><?= nl2br(htmlspecialchars($msg['content'])) ?></p>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p class="text-muted">Aucun message encore.</p>
              <?php endif; ?>
            </div>
          </div>

          <!-- Formulaire d'envoi -->
          <div class="card">
            <div class="card-header pb-0">
              <h6>Répondre</h6>
            </div>
            <div class="card-body">
              <form method="POST">
                <input type="hidden" name="send_message" value="1">
                <div class="mb-3">
                  <textarea name="content" class="form-control" rows="3" placeholder="Écrivez votre réponse..." required></textarea>
                </div>
                <button type="submit" class="btn bg-gradient-info">Envoyer</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <footer class="footer pt-3">
        <div class="container-fluid">
          <div class="copyright text-center text-sm text-muted">
            © <script>document.write(new Date().getFullYear())</script>, Helpdesk PRO
          </div>
        </div>
      </footer>
    </div>
  </main>

  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
</body>
</html>