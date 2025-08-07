<?php


namespace xzncit\core\message;


class Voice extends Message {

    protected $attribute = [
        "MsgType"      => "image",
        "CreateTime"   => "",
        "ToUserName"   => "",
        "FromUserName" => "",
        "Voice"        => [],
    ];

    /**
     * Voice constructor.
     * @param string $mediaId
     */
    public function __construct(string $mediaId=""){
        $this->setAttribute([
            "CreateTime"    =>  time(),
            "Voice"         =>  ['MediaId' => $mediaId]
        ]);
    }

}