<?php


namespace mall\model\chat;


use mall\model\Model;

class ChatPhraseModel extends Model {

    protected $name = "chat_phrase";
    protected $type = [
        "id"             => "integer",
        "service_id"    => "integer",
        "create_time"    => "integer"
    ];

    public function setContentAttr($value){
        return strip_tags(trim($value));
    }

}