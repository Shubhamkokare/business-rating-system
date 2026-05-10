<?php

include __DIR__ . '/../db.php';

$query = "
SELECT b.*,
IFNULL(AVG(r.rating),0) as avg_rating
FROM businesses b
LEFT JOIN ratings r
ON b.id = r.business_id
GROUP BY b.id
ORDER BY b.id DESC
";

$result = $conn->query($query);

?>

<table class="table table-bordered">

    <thead>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Actions</th>
            <th>Average Rating</th>
        </tr>

    </thead>

    <tbody>

    <?php while($row = $result->fetch_assoc()) { ?>

        <tr id="row_<?php echo $row['id']; ?>">

            <td><?= $row['id']; ?></td>

            <td><?= $row['name']; ?></td>

            <td><?= $row['address']; ?></td>

            <td><?= $row['phone']; ?></td>

            <td><?= $row['email']; ?></td>

            <td>

                <button class="btn btn-sm btn-primary editBtn"
                        data-id="<?= $row['id']; ?>">
                    Edit
                </button>

                <button class="btn btn-sm btn-danger deleteBtn"
                        data-id="<?= $row['id']; ?>">
                    Delete
                </button>

            </td>

            <td>

                <div class="rating-view"
                     data-id="<?= $row['id']; ?>"
                     data-score="<?= $row['avg_rating']; ?>">
                </div>

                <small>
                    <?= number_format($row['avg_rating'],1); ?>
                </small>

            </td>

        </tr>

    <?php } ?>

    </tbody>

</table>