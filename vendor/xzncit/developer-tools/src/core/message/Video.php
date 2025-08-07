<?php


namespace xzncit\core\message;


class Video extends Message {

    protected $attribute = [
        "CreateTime"   => "",
        "MsgType"      => "video",
        "Video"        => [],
        "ToUserName"   => "",
        "FromUserName" => ""
    ];

    /**
     * Video constructor.
     * @param array $data [
     *      "MediaId"=>media_id
     *      "Title"=>"",
     *      "Description"=>""
     * ]
     */
    public function __construct(array $data=[]){
        $this->setAttribute([
            "CreateTime"    =>  time(),
            "Video"         =>  $data
        ]);
    }

}