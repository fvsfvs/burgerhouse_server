<?php

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $objNewTitle = trim($_POST['edit-title']);
    $objNewDescription = isset ($_POST['edit-description']) ? trim($_POST['edit-description']) : "";
    $objId = intval($_POST['id-setter']);
    $DeleteObj = intval($_POST['del-cb']);
    $parentId = intval($_POST['parent-select']);


}

$obj = Objects::getInstance();

if (isset($objNewTitle) and $DeleteObj == 0 and $objId > 0 and isset($parentId)) {
    $obj->editObject($objId, $objNewTitle, $objNewDescription, $parentId, $cascade);
    header('Location: '.BASE_URL.'admin.php');
}
else if (isset($DeleteObj) and $DeleteObj > 0) {
    $obj->deleteObjects($DeleteObj);
    header('Location: '.BASE_URL.'admin.php');
}
else if ($objId == 0 and isset($parentId) and $parentId >= 0 and isset($objNewTitle)) {
    $obj->addObject($objNewTitle, $objNewDescription, $parentId);
    header('Location: '.BASE_URL.'admin.php');
}

function showObjects() {

    $obj = Objects::getInstance();
    $objects = $obj->getObjectsByParent(0);
    $finalhtml = "";
    foreach ($objects as $object) {   
        $finalhtml .= (render($object));
    }
    global $htmlObjects;
    return $htmlObjects;
}

function showObjectsAdmin() {
    $obj = Objects::getInstance();
    global $htmlObjects;
    $objects = $obj->getObjectsByParent(0);
    
    $htmlObjects = "<a href = '#' data-id ='0' class = 'add-link'><img src = '".BASE_URL."assets/img/plus.png' class ='plus'>Добавить объект в главную категорию</a>";
    foreach ($objects as $object) {   
       renderAdmin($object);
    }
    
    return $htmlObjects;
}

function render($object) {

    $obj = Objects::getInstance();
    static $html = '';
    global $htmlObjects;
    $html .= "<div class = 'object-user' data-id='{$object['object_id']}'>";
    $html .= "<span class='name' title = 'показать описание'>{$object['name']}  </span>";
    $html .= "<div id='description' class='description none'>{$object['description']}</div>";

    $children =$obj->getObjectsByParent($object['object_id']);
    if (!empty($children)) {
        $html .= "  <img src = '".BASE_URL."assets/img/plus-min.png' data-id='{$object['object_id']}' class ='plus' title = 'раскрыть'>";
        $html .= "<ul class ='uls none' data-id='{$object['object_id']}'>";
        foreach ($children as $child) {
            $html .= "<li>";
            render($child);
            $html .= "</li>";
        }
        $html .= "</ul>";
        
    }
    $html .= "</div>";
    $htmlObjects .= $html;
    
    $html = "";
}

function renderAdmin($object) {

    $obj = Objects::getInstance();
    static $html = '';
    global $htmlObjects;
       
    $html .= "<div class = 'object-user' data-id='{$object['object_id']}' data-par='{$object['parent_id']}'>";
    $html .= "<span class='name-a'>{$object['name']}  </span>";
    $html .= "  <img src = '".BASE_URL."assets/img/edit.png' data-id='{$object['object_id']}' class ='edit' title = 'редактировать'>";
    $html .= "  <img src = '".BASE_URL."assets/img/minus.png' data-id='{$object['object_id']}' class ='delete' title = 'удалить'>";
    $html .= "<a href = '#' title = 'добавить потомка' data-id ='{$object['object_id']}' 
        class = 'add-link'><img src = '".BASE_URL."assets/img/plus.png'></a>";
    $html .= "<div class='admin-description'>{$object['description']}</div>";

    $children = $obj->getObjectsByParent($object['object_id']);
    if (!empty($children)) {
        
        $html .= "<ul class ='uls' data-id='{$object['object_id']}'>";
        foreach ($children as $child) {
            $html .= "<li>";
            renderAdmin($child);
            $html .= "</li>";
        }
        $html .= "</ul>";
    }
    $html .= "</div>";
    
    $htmlObjects .= $html;
    
    $html = "";
}

function selectBuilder(){
    $obj = Objects::getInstance();
    $objects = $obj->getAllObjects();
    $selectHtml = "<label>Родительская категория</label>";
    $selectHtml .= "<select name = 'parent-select' class ='parent-select' disabled>";
    $selectHtml .="<option value = '0'>Главная категория</option>";
    foreach ($objects as $object) {
        $selectHtml .="<option value = {$object['object_id']}>{$object['name']}</option>";
    }
    $selectHtml .="</select>";
    return $selectHtml;
}