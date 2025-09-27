<?php
    // namespace xxx
    // If namspace is used, methods on default one has to begin with a \
    
    class Articles{
        public static function GenerateArticles(int $count) : array {
            $contents = file_get_contents("posts.json");

            $decoded = json_decode($contents);

            $maped_data = array_map(function($item) {
                $article = new Article();
                $article->title = $item->title;
                $article->content = $item->content;
                return $article;
            }, array_slice($decoded, 0, $count));

            return $maped_data;

        }
    }
    

?>