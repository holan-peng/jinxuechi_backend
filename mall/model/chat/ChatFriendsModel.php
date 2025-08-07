<?php


namespace mall\model\chat;


use think\facade\Db;
use mall\model\Model;

class ChatFriendsModel extends Model {

    protected $name = "chat_friends";
    protected $type = [
        "id"                => "integer",
        "group_id"          => "integer",
        "service_id"       => "integer",
        "user_id"           => "integer",
        "online"            => "integer",
        "is_del"            => "integer",
        "create_time"       => "integer",
        "delete_time"       => "integer",
        "last_online_time"  => "integer"
    ];

}