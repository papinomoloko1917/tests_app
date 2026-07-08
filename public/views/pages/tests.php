<?php if (!empty($questions)): ?>
    <ol class="list-group list-group-numbered">
        <?php foreach ($questions as $question): ?>
            <li class="list-group-item d-flex justify-content-between align-items-start">
                <span class="me-auto"><?= htmlspecialchars($question['title'] ?? 'Без названия') ?></span>
                <form class="mx-3" action="/change" method="post">
                    <input name="id" type="text" hidden value="<?= $question['id'] ?>">
                    <button type="submit" class="btn btn-success btn-sm">Редактировать</button>
                </form>
                <form action="/delete" method="post">
                    <input name="id" type="text" hidden value="<?= $question['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ol>
<?php else: ?>
    <p class="text-muted">Вопросы не найдены</p>
<?php endif; ?>
