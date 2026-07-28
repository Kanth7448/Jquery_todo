<?php

include "db.php";

$sql = "SELECT * FROM tasks ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {

?>

    <li>

        <span class="text">
            <?php echo $row['task']; ?>
        </span>

        <button
            class="edit"
            data-id="<?php echo $row['Id']; ?>">
            Edit
        </button>

        <button
            class="delete"
            data-id="<?php echo $row['Id']; ?>">
            Delete
        </button>

    </li>

<?php

}

?>