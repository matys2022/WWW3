<?php 
    // Extends is used for inheriting props from parents
    // Implements is used for interfaces
    // class Article extends Item implements Iterator {

    class Article extends Item{
        private string $title, $content;
        
        public static $lastId;
        
        //Contruct of an object is defined using a magic method __construct
        // Default non-required params have to be at the end 
        public function __construct(int $id = 0)
        {
            $this -> title = "Not set";
            $this -> content = "No contains";
            if($id > 0){
                $this -> id = $id;
                self::$lastId = $id;
            }else{
                $this -> id = ++self::$lastId;
            }
        }
        

        // This getter returns values for any prop of the class based of the name;
        public function __get($name)
        {
            // var_dump(get_class_vars(__CLASS__));
            // $this is used for an instance of an object, thus it is used when displaying object vars, 
            // props that have no value will not be displayed
            // var_dump(get_object_vars($this));

            // Parent points to the parent object
            // parent::__get($name);

            if(!array_key_exists($name, get_class_vars(__CLASS__)))
            {
                throw new Exception("Key doesnt exist");
            }
            
            return $this->$name;
        }
        public function __set($name, $value)
        {
            // Check wheter does param exit in the class
            if(!array_key_exists($name, get_class_vars(__CLASS__))){
                throw new Exception("Key {$name} doesnt exist in current context");
            }

            if(in_array($name, ["id", "author"])){
                throw new Exception("Property {$name} is read-only");
            }

            $this->$name = $value;
        }

        /* Iterator interface */
        // Rewind runs the foreach
        // Valid checks if the item is correct
        // Key sets value for $k in foreach($coll as $k => $v)
        // Value sets value for value $v
        // function rewind(): void
        // {
            
        // }
        // function next(): void
        // {
            
        // }
        // function valid(): bool
        // {
            
        // }
        // function key(): mixed
        // {
            
        // }
        // function current(): mixed
        // {
            
        // }
    }
?>