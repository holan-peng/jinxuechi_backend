<?php


namespace xzncit\core\message;


class Music extends Message {

    protected $attribute = [
        'CreateTime'   => "",
        'MsgType'      => "music",
        'Music'     => [],
        'ToUserName'   => "",
        'FromUserName' => ""
    ];

    /**
     * Music constructor.
     * @param array $data [
     *      "Title"=>"",
     *      "Description"=>"",
     *      "MusicUrl"=>"",
     *      "HQMusicUrl"=>"",
     *      "ThumbMediaId"=>""
     * ]
     */
    public function __construct(array $data=[]){
        $this->setAttribute([
            "CreateTime"    =>  time(),
            "Music"         =>  $data
        ]);
    }

}