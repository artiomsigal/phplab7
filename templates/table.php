<table border="1">

<?php foreach ($trainings as $data): ?>

<tr>
    <td><?= htmlspecialchars($data['title']) ?></td>
    <td><?= htmlspecialchars($data['description']) ?></td>
    <td><?= htmlspecialchars($data['workout_date']) ?></td>
    <td><?= htmlspecialchars($data['duration']) ?></td>
    <td><?= htmlspecialchars($data['intensity']) ?></td>
    <td><?= htmlspecialchars($data['type']) ?></td>

    <td>
        <?= !empty($data['place'])
            ? implode(", ", $data['place'])
            : "—"
        ?>
    </td>
</tr>

<?php endforeach; ?>

</table>