<?php

require 'DB.php';

session_start();

if (!isset($_SESSION['loggedInUser'])) {
    header('Location: login.php');
    die();
}

$userid = $_SESSION['loggedInUser'];

if (isset($_POST['task']) && !empty($_POST['task'])) {
    $task = $_POST['task'];
    $deadline = $_POST['deadline'];
    if ($deadline < date("Y-m-d")) {
        $adderror = "you cant add tasks in the past.";
    } else {
        $quer = $pdo->prepare("INSERT INTO taken (gebruikerID, task, deadline) VALUES(?, ?, ?)");
        $quer->bindParam(1, $userid);
        $quer->bindParam(2, $task);
        $quer->bindParam(3, $deadline);
        $quer->execute();

        header("location: index.php");
        exit;
    }
}


$qr = $pdo->prepare("SELECT taken.*, gebruikers.username FROM taken INNER JOIN gebruikers ON taken.gebruikerID = gebruikers.id WHERE taken.gebruikerID = :userid ORDER BY deadline ASC");
$qr->bindparam(':userid', $userid);
$qr->execute();
$taken = $qr->fetchall();
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>task manager</title>
</head>

<body>
    <?php

    $total = 0;
    $done = 0;
    $open = 0;
    if (isset($taken)) {
        $total = count($taken);

        foreach ($taken as $t) {
            if ($t['done'] === 'yes') {
                $done++;
            }
        }
        $open = $total - $done;
    }
    ?>
    <div class='bar'>
        <div class='left'>
            <h1 class="title">tasks manager</h1>
        </div>

        <div class='middle'>
            <div class="stats">
                <span>Total: <?= $total ?></span>
                <span>Done: <?= $done ?></span>
                <span>Open: <?= $open ?></span>
            </div>
        </div>

        <div class='bar-right'>
            <?php if (isset($_SESSION['user']) && !empty($_SESSION['user'])) { ?>
                <h2 class="user">user: <?php echo $_SESSION['user'] ?></h2>
            <?php } ?>

            <a class="logout" href="logout.php">logout</a>
        </div>
    </div>

    <?php if (isset($_GET['editer'])) { ?>
        <p style=color:red;><?= "something gone wrong please retry!" ?></p>
    <?php } ?>

    <div class='layout'>
        <div class='left'>
            <div class="addd">
                <h1>Add task:</h1>
                <?php if (isset($adderror)) { ?>
                    <a style="color:red;"><?php echo $adderror; ?></a>
                <?php } ?>
                <form class="add" action="index.php" method="POST">
                    <label>task: </label>
                    <input class="ad" type="text" name="task" id="task" required placeholder="type your new task">

                    <label>deadline:</label>
                    <input class="ad" type="date" name="deadline" id="deadline" required>

                    <button type="submit">Add</button>
                </form>
            </div>
        </div>

        <div class='middle'>
            <?php if (empty($taken)) { ?>
                <p class="empty">No tasks yet. Add one!</p>
            <?php } else { ?>
                <table>
                    <tr>
                        <th>task</th>
                        <th>deadline</th>
                        <th>done?</th>
                    </tr>
                    <?php foreach ($taken as $tasks) { ?>
                        <?php
                        $class = '';
                        if ($tasks['done'] === 'yes') {
                            $class = 'green';
                        } else if ($tasks['done'] === 'no') {
                            $class = 'red';
                        }
                        ?>
                        <tr>
                            <td><?= $tasks['task'] ?></td>
                            <td><?= $tasks['deadline'] ?></td>
                            <td>
                                <p><a class="<?= $class ?>" href="progress.php?id=<?= $tasks['id'] ?>&done=<?= $tasks['done'] ?>"><?= $tasks['done'] ?></a></p>
                            </td>
                            <td class="delete"><a class="delete" href="delete.php?id=<?= $tasks['id'] ?>">delete</a></td>
                            <td class="edit"><a class="edit" href="edit.php?id=<?= $tasks['id'] ?>">edit</a></td>
                        </tr>
                    <?php } ?>
                <?php } ?>
                </table>
        </div>

        <div class='right'>
        </div>
    </div>
</body>

</html>