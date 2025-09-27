<?php

// Import user-defined class
// include "Articles.php";
require_once("Articles.php");

// Once php is unable to find a class, that means it is not imported within; It will run this method. 
// It will take the name of the class and pass it as lambda parameter.
spl_autoload_register(function ($classname){
    
    require_once("{$classname}.php");
});

// Define a variable 
$printed = 0;

// Define a constant
define("ARTICLE_COUNT", 10);


$articles = Articles::GenerateArticles(10);

$user = "Admin";

// var_dump($articles);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP test</title>
</head>
<body>
    <nav>
        <?php 
        if(isset($user)) :
            ?>
            <a href="">Sign out</a>
        <?php 
        else :
        ?>
        <a href="">Sign in</a>
        <?php endif;?>
    </nav>
    <main>
        <?php foreach ($articles as $article) : ?>
        <article>
            <h3><?php echo $article->title?></h3>
            <p><?php echo $article->content?></p>
            <a href=""><?php echo $article->id ?></a>
        </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
