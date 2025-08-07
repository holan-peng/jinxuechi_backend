<?php


namespace mall\model\chat;


use mall\model\Model;

class ChatGroupModel extends Model {

    protected $name = "chat_group";
    protected $type = [
        "id"    => "integer"
    ];

    public function setNameAttr($value){
        return strip_tags(trim($value));
    }

    public function setDescriptionAttr($value){
        return strip_tags(trim($value));
    }

}