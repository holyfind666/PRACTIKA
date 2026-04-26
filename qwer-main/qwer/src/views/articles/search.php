<?php if(empty($_GET['1'])) ?>
<h1>Поиск по Сайту</h1>
<form action="">
    <label for="search">Введите запрос</label>
    <input class="form-control" type="text" name="q" id="search">
    <input  type="submit">
</form>

<?php else: ?>
    <h1>Результаты поиска </h1>
    <p>По запросу <?=$_GET['q'] ?>
<section id="blogList" class="row row-cols-1 row-cols-lg-2 row-cols-xl-3 row-cols-xxl-4 g-2">
    <?php foreach ($articles as $article): ?>
        <article class="col">
            <div class="card">
               
                <?php if ($article->getImg() !== null): ?>
                    <img src="<?= htmlspecialchars($article->getImg()) ?>" class="card-img-top" alt="Изображение к статье">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($article->getName()) ?></h5>
                    <h5><?= htmlspecialchars($article->getAuthor()->getNickname()) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($article->getText()) ?></p>
                    <a href="article/<?= $article->getId() ?>" class="btn btn-dark card-button">Подробнее</a>
                    <?php if (isset($user) && $user && $user->getId() === $article->getAuthor_id()): ?>
                        <a href="/qwer/article/<?= $article->getId() ?>/delete" class="btn btn-danger card-button"
                            onclick="return confirm('Вы уверены, что хотите удалить эту статью?')">
                            Удалить
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php if (isset($user) && $user): ?>
    <div class="text-center mt-4">
        <a href="/qwer/articles/add" class="btn btn-dark btn-lg w-100 add-article-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-plus-circle me-2" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
            </svg>
            Добавить статью
        </a>
    </div>
<?php endif; ?>