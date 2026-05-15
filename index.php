<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeCache | Pro Developer Vault</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="app-container" style="position: relative;">
    
    <?php
    // ডাটাবেস থেকে টোটাল টাস্ক কাউন্ট করা
    $count_res = $db->query("SELECT id FROM dev_tasks");
    $total_tasks = $count_res->num_rows;
    ?>
    
    <div class="task-count-badge">
        Total Tasks: <?php echo $total_tasks; ?>
    </div>

    <div class="header">
        <h1>CodeCache</h1>
        <p>Your ultimate dev workflow vault.</p>
    </div>

    <?php
    if(isset($_POST['save'])){
        $title = $db->real_escape_string($_POST['title']);
        $cat = $_POST['category'];
        $pri = $_POST['priority'];
        $db->query("INSERT INTO dev_tasks (title, category, priority) VALUES ('$title', '$cat', '$pri')");
        header("Location: index.php");
    }

    if(isset($_GET['del'])){
        $id = $_GET['del'];
        $db->query("DELETE FROM dev_tasks WHERE id=$id");
        header("Location: index.php");
    }
    ?>

    <div class="form-box">
        <form action="index.php" method="POST">
            <div class="input-row">
                <input type="text" name="title" placeholder="New code snippet or task..." required>
            </div>
            <div class="input-row">
                <select name="category">
                    <option value="Frontend">Frontend</option>
                    <option value="Backend">Backend</option>
                    <option value="Database">Database</option>
                    <option value="Python">Python</option>
                </select>
                <select name="priority">
                    <option value="Low">Low</option>
                    <option value="Medium" selected>Medium</option>
                    <option value="High">High</option>
                </select>
            </div>
            <button type="submit" name="save" class="btn-save">CACHE IT</button>
        </form>
    </div>

<div class="task-list">
        <?php
        $priorities = ['High', 'Medium', 'Low'];
        
        foreach($priorities as $prio):
            $rows = $db->query("SELECT * FROM dev_tasks WHERE priority='$prio' ORDER BY id DESC");
            
            if($rows->num_rows > 0): ?>
                <div style="margin-top: 25px; margin-bottom: 10px; border-bottom: 1px solid #333; padding-bottom: 5px;">
                    <span style="font-size: 0.75rem; font-weight: bold; color: <?php 
                        echo ($prio == 'High') ? '#ff4444' : (($prio == 'Medium') ? '#ffbb33' : '#00c851'); 
                    ?>; text-transform: uppercase; letter-spacing: 1px;">
                        <?php echo $prio; ?> Priority
                    </span>
                </div>

                <?php while($task = $rows->fetch_assoc()): ?>
                    <div class="task-card priority-<?php echo $task['priority']; ?>">
                        <div class="task-info">
                            <h4 id="t-<?php echo $task['id']; ?>"><?php echo htmlspecialchars($task['title']); ?></h4>
                            <span><?php echo $task['category']; ?></span>
                        </div>
                        <div class="actions">
                            <span class="copy-btn" onclick="copyToClipboard('t-<?php echo $task['id']; ?>')">Copy</span>
                            <a href="index.php?del=<?php echo $task['id']; ?>" class="btn-del" title="Delete Task">&times;</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        <?php endforeach; 

        if($total_tasks == 0) {
            echo "<p style='text-align:center; color:#444; margin-top:40px;'>No code cached yet. Start adding!</p>";
        }
        ?>
    </div>
    </div>

<script>
    function copyToClipboard(id) {
        const text = document.getElementById(id).innerText;
        navigator.clipboard.writeText(text).then(() => {
            alert("✅ Copied to clipboard!");
        });
    }
</script>

</body>
</html>