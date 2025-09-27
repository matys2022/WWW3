<?php
    abstract class Item{
        protected int $id;

        public function __get($name)
        {
            return $this->$name;
        }
    }
?>