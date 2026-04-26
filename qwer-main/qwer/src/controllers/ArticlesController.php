<?php
namespace src\controllers;

use src\models\Articles;
use src\exceptions\NotFoundException;
use src\exceptions\UnAuthorizeException;
use src\exceptions\InvalidArgumentException;

class ArticlesController extends Controller
{
    public function index()
    {
        $articles = Articles::findAll();
        $this->view->renderHtml('articles/index.php', ['articles' => $articles]);
    }

    public function view(int $id)
    {
        $article = Articles::getById($id);
        if ($article === null) {
            throw new NotFoundException();
        }
        $this->view->renderHtml('articles/view.php', ['article' => $article]);
    }

    public function edit(int $id)
    {
        $article = Articles::getById($id);
        if ($article === null) {
            throw new NotFoundException();
        }

        if ($this->user === null || $this->user->getId() !== $article->getAuthor_id()) {
            throw new UnAuthorizeException();
        }

        if (!empty($_POST)) {
            try {
                $article->updateFromArray($_POST,$_FILES['img'],$this->user);
                header("Location: /qwer/article\/{$article->getId()}");
            } catch (InvalidArgumentException $e) {
                $this->view->renderHtml('articles/edit.php', ['error' => $e->getMessage()]);
                return;
            }

        }

        $this->view->renderHtml('articles/edit.php', ['article' => $article]);
    }

    public function add()
    {
        if ($this->user === null) {
            throw new UnAuthorizeException();
        }
        if (!empty($_POST)) {
            try {
                $article = Articles::create($_POST,$_FILES['img'],$this->user);
                header("Location: /qwer/article/{$article->getId()}");
                exit;
            } catch (InvalidArgumentException $e) {
                $this->view->renderHtml('articles/add.php', ['error' => $e->getMessage()]);
                return;
            }
        }
        $this->view->renderHtml('articles/add.php');
        
    }

    public function delete(int $id)
{
    $article = Articles::getById($id);
    if ($article === null) {
        throw new NotFoundException();
    }
    
    if ($this->user === null || $this->user->getId() !== $article->getAuthor_id()) {
        throw new UnAuthorizeException();
    }
    $article->delete();
    header("Location: /qwer/articles");
    exit;
}
public function search(){
    if(empty($_GET['q'])){
        $this->view->renderHTML('articles/search')
        return;
    }
     else {
        $articles = Articles::search($_GET['q']);
        $this->view->renderHTML('articles/search',['articles' => $articles] );
     }
}
}