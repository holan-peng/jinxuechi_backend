<?php


namespace xzncit\core\message;


class Text extends Message {

    protected $attribute = [
        "MsgType"      => "text",
        "CreateTime"   => "",
        "Content"      => "",
        "ToUserName"   => "",
        "FromUserName" => "",
    ];

    /**
     * Text constructor.
     * @param string $content
     */
    public function __construct(string $content=""){
        $this->setAttribute([
            "CreateTime"=>time(),
            "Content"=>$content
        ]);
    }

}