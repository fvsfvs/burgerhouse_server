<?php

Class Objects
{
    public $deleteArr = [];
    protected static $instance = NULL;

    protected function __construct(){

    }

    public static function getInstance() {
        if (self::$instance == NULL) {
            self::$instance = new Objects;
        }
        return self::$instance;
    }

    public function getAllObjects() {
        $sql = "SELECT * FROM objects";
        $query = dbQuery($sql, []);
        $objects = $query->fetchAll();
        return $objects === false ? null : $objects;
    }


    public function getObjectsByParent($parentId) {
        $sql = "SELECT * FROM objects WHERE parent_id=:parent_id";
        $query = dbQuery($sql, ['parent_id' => $parentId]);
        $objects = $query->fetchAll();
        return $objects === false ? null : $objects;
    }

    protected function objectDeletePrepare($parentId) {

        array_push($this->deleteArr, $parentId);
        $children = $this->getObjectsByParent($parentId);
        foreach ($children as $child) {        
            $this->objectDeletePrepare($child['object_id']);
        }
    }
    
    public function deleteObjects($parentId) {

        $this->objectDeletePrepare($parentId);
        foreach ($this->deleteArr as $delObj) {
            $params = ['object_id' => $delObj];
            $sql = "DELETE FROM objects WHERE object_id=:object_id";
            dbQuery($sql, $params);
        }
        
    }
    protected function getObjectById($id){
        $sql = "SELECT * FROM objects WHERE id=:object_id";
        $query = dbQuery($sql, ['object_id' => $id]);
        $object = $query->fetch();
        var_dump($object);
        return $object === false ? null : $object;
    }
    
    public function editObject($id, $name, $desc, $parent_id) {
      
        $params = ['object_id' => $id, 'name' => $name, 'description' => $desc, 'parent_id' => $parent_id];
        $sql = "UPDATE `objects` SET `name`=:name, `description`=:description, `parent_id`=:parent_id WHERE `object_id`=:object_id";
        dbQuery($sql, $params);
    }
    
    public function addObject($name, $desc, $parentId) {
        $params = ['name' => $name, 'description' => $desc, 'parent_id' => $parentId];
        $sql = "INSERT INTO `objects` (`name`, `description`, `parent_id`) VALUES (:name, :description, :parent_id)";
        dbQuery($sql, $params);
    }


}