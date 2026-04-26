<?php
namespace src\models;
use src\serveses\DB;
use src\exceptions\invalidArgumentException;
// namespace src\Views;
class Articles extends ActiveRecordEntity
{
    protected $author_id;
    protected $name;
    protected $text;
    protected $created_at;
    protected $img = null;

    // protected static function getTableName(): string
    // {
    //     return 'articles';
    // }
    public function getImg(){
         return $this->img;
    }
    public function getAuthor_id(): int 
    {
        return $this->author_id;
    }
    public function getName(): string 
    {
        return $this->name;
    }
    public function getText(): string 
    {
        return $this->text;
    }
    public function setName($name)
    {
        $this->name = $name;
    }
    public function setText($text)
    {
        $this->text = $text;
    }
    public function setAuthor_id($author_id)
    {
        $this->author_id = $author_id;
    }
    public function getCreated_at(): int 
    {
        return $this->created_at;
    }

    public static function create(array $fields, array $imgFile, User $author): Articles
    {
    if(empty($fields['name'])){
        throw new \invalidArgumentException('не передано название статьи ');
    }    
     if(empty($fields['text'])){
        throw new \invalidArgumentException('не передан текст статьи ');
    } 
     if($imgFile['size'] > 10*1024*1024){
        throw new \invalidArgumentException('Файл не должен быть больше 10 МБ ');
    }
    $article= new Articles();
    $article->name = $fields['name'] ;
    $article->text = $fields['text'] ;
    $article->author_id = $author->getId();

    if(!empty($imgFile['name'])){
        $fieldPath = 'uploads/' . $imgFile['name'];
        $article->img = $fieldPath;
        
        if(!move_uploaded_file($imgFile['tmp_name'], $fieldPath)){
            throw new \invalidArgumentException('Ошибка при загрузке файла');
        }
    }

    $article->save();
    return $article;

    }
    // В User.php
    public static function getById($id): ?self
    {
        $db = DB::getInstance();
        $entities = $db->query("SELECT * FROM `" . static::getTableName() . "` WHERE id = :id", [':id' => $id], static::class);
        return $entities ? $entities[0] : null;
    }
    protected static function getTableName(): string
    {
        return 'articles';
    }
    public function getAuthor(): User
    {
        return User::getById($this->author_id);
    }


    public  function updateFromArray(array $fields, $imgFile) :Articles
    {
        if(empty($fields['name'])){
        throw new \invalidArgumentException('не передано название статьи ');
    }    
     if(empty($fields['text'])){
        throw new \invalidArgumentException('не передан текст статьи ');
    } 
     if($imgFile['size'] > 10*1024*1024){
        throw new \invalidArgumentException('Файл не должен быть больше 10 МБ ');
    }

    $this->name = $fields['name'] ;
    $this->text = $fields['text'] ;


    if(!empty($imgFile['name'])){
        $fieldPath = 'uploads/' . $imgFile['name'];
        $this->img = $fieldPath;
        
        if(!move_uploaded_file($imgFile['tmp_name'], $fieldPath)){
            throw new \invalidArgumentException('Ошибка при загрузке файла');
        }
    }

    $this->save();
    return $this;
    }

}