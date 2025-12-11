<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include "config.php";

// retrieve tasks based on role
if ($_SESSION['role'] == 'admin') {
    $res = mysqli_query($conn, "SELECT tasks.*, users.username FROM tasks LEFT JOIN users ON users.id = tasks.user_id ORDER BY tasks.id DESC");
} else {
    $uid = intval($_SESSION['user_id']);
    $res = mysqli_query($conn, "SELECT tasks.*, users.username FROM tasks LEFT JOIN users ON users.id = tasks.user_id WHERE user_id=$uid ORDER BY tasks.id DESC");
}
$tasks = [];
while ($r = mysqli_fetch_assoc($res)) $tasks[] = $r;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>BUAT TUGAS - UPRAK</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <!-- Header -->
  <header class="header">
    <h1>UPRAK</h1>
    <p>KELOLA TUGAS ANDA DENGAN SIMPLE</p>
    <div style="position:absolute;right:20px;top:18px;color:var(--color-text-secondary)">
      Hello, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)
      | <a href="logout.php" style="color:var(--color-accent-pink)">Logout</a>
    </div>
  </header>

  <!-- Input Area -->
  <div class="input-wrapper">
    <form action="add.php" method="POST" id="addForm">
      <div class="input-group">
        <input type="text" name="text" id="taskInput" class="input-field" placeholder="Tambahkan tugas baru..." autocomplete="off" required>
      </div>
      <div class="datetime-group">
        <div class="datetime-input-wrapper">
          <label class="datetime-label">Tanggal</label>
          <input type="date" name="date" id="taskDate" class="datetime-field">
        </div>
        <div class="datetime-input-wrapper">
          <label class="datetime-label">Waktu</label>
          <input type="time" name="time" id="taskTime" class="datetime-field">
        </div>
      </div>
      <button class="btn" id="addBtn" type="submit">Tambah Tugas</button>
    </form>
  </div>

  <!-- Task List -->
  <div id="taskList" class="task-list">
    <?php if (count($tasks) === 0): ?>
      <div class="empty-state">Tidak ada tugas. Tambahkan tugas baru!</div>
    <?php endif; ?>

    <?php foreach ($tasks as $task): 
        $completed = $task['completed'] ? 'completed' : '';
        $checked = $task['completed'] ? 'checked' : '';
    ?>
      <div class="task-card <?php echo $completed; ?>" id="task-<?php echo $task['id']; ?>">
        <div class="task-checkbox <?php echo $checked; ?>" onclick="toggleTask(<?php echo $task['id']; ?>)"></div>
        <div class="task-content">
          <div class="task-text"><?php echo htmlspecialchars($task['text']); ?></div>
          <div class="task-datetime">
            <?php if ($task['date']) echo '<span class="task-date">📅 '.htmlspecialchars($task['date']).'</span>'; ?>
            <?php if ($task['time']) echo '<span class="task-time">🕐 '.htmlspecialchars($task['time']).'</span>'; ?>
            <?php if (isset($task['username'])) echo ' • <small style="color:var(--color-text-secondary)">oleh '.htmlspecialchars($task['username']).'</small>'; ?>
          </div>
        </div>
        <div class="task-actions">
          <?php if ($_SESSION['role'] == 'admin' || $task['user_id'] == $_SESSION['user_id']): ?>
            <a class="btn-icon edit" href="edit.php?id=<?php echo $task['id']; ?>" title="Edit">✎</a>
            <a class="btn-icon delete" href="delete.php?id=<?php echo $task['id']; ?>" onclick="return confirm('Hapus tugas?')" title="Hapus">✕</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-stat">Total: <span id="totalTasks"><?php echo count($tasks); ?></span> tugas</div>
    <div class="footer-stat">Selesai: <span id="completedTasks"><?php echo count(array_filter($tasks, function($t){return $t['completed']==1;})); ?></span></div>
  </footer>
</div>

<script>
function toggleTask(id){
    var xhr = new XMLHttpRequest();
    xhr.open('POST','toggle.php',true);
    xhr.setRequestHeader('Content-type','application/x-www-form-urlencoded');
    xhr.onload = function(){
        if (xhr.status===200){
            var card = document.getElementById('task-'+id);
            var checkbox = card.querySelector('.task-checkbox');
            var completed = card.classList.contains('completed');
            if(completed){
                card.classList.remove('completed'); checkbox.classList.remove('checked');
            } else {
                card.classList.add('completed'); checkbox.classList.add('checked');
            }
            // update footer counts quickly
            var total = document.querySelectorAll('.task-card').length;
            var done = document.querySelectorAll('.task-card.completed').length;
            document.getElementById('totalTasks').textContent = total;
            document.getElementById('completedTasks').textContent = done;
        } else {
            alert('Gagal update status');
        }
    };
    xhr.send('id='+encodeURIComponent(id));
}
</script>
</body>
</html>
