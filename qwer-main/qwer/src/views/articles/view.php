<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="../src/assets/css/main.css"> -->
    <title>НОВОСТИ | Информация статьи</title>
</head>
<body>
    <h1><?= $article->getName() ?></h1>
    <?php if($article->getImg() !== null) :?>
        <img src='<?=$article->getImg()  ?>' width='400px' >
    <?php endif;?>

    <?= $article->getText() ?><br><br>
    <a href="articles/" class="btn btn-dark card-button">Назад</a>
    <a href="article/<?= $article->getId()?>/edit" class="btn btn-dark card-button">Изменить</a>
    <?php if (isset($user) && $user && $user->getId() === $article->getAuthor_id()): ?>
       <a href="/qwer/article/<?= $article->getId() ?>/delete" class="btn btn-danger card-button"
           onclick="return confirm('Вы уверены, что хотите удалить эту статью?')">
           Удалить
       </a>
    <?php endif; ?>
    <!-- <?php // $article->getAuthor()->getNickname() ?>  -->
</body>
</html>