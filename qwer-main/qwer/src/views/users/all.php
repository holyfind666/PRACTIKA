<h1>Список пользователей</h1>

<?php if (empty($users)): ?>
    <p>Пользователей пока нет.</p>
<?php else: ?>
    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        <?php foreach ($users as $user): ?>
            <div style="border: 1px solid #ccc; padding: 15px; width: 250px;">
                <strong><?= htmlspecialchars($user->getNickname()) ?></strong><br>
                Email: <?= htmlspecialchars($user->getEmail()) ?><br>
                Роль: <?= $user->getRole() ?><br>
                Статус: <?= $user->getIs_confirmed() ? 'Подтверждён' : 'Не подтверждён' ?><br>
                Регистрация: <?= htmlspecialchars($user->getCreated_at()) ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<p><a href="/htdocs/">На главную</a></p>