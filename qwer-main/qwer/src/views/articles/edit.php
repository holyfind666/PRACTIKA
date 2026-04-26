<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h1 class="card-title text-center mb-4 h2">Редактирование статьи</h1>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST"  enctype='multipart/form-data'>

                        <div class="mb-3">
                            <label for="inputName" class="form-label">Название статьи</label>
                            <input type="text" class="form-control" id="inputName" name="name"
                                value="<?= $_POST['name'] ?? $article->getName()?>" placeholder="название">
                        </div>

                        <div class="mb-3">
                            <label for="inputText" class="form-label">Текст статьи</label>
                            <textarea type="text" class="form-control" id="inputName" name="text"
                                value="<?= $_POST['text'] ?? $article->getText() ?>"> </textarea>
                        </div>

                        <div class="mb-3">
                            <label for="inputImg" class="form-label">Файл</label>
                            <input type="file" class="form-control" id="inputImg" name="img">
                        </div>

                        <button type="submit" class="btn btn-dark card-button w-100 py-2">Отправить</button>
                     
                    </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>