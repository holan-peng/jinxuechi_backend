<?php


namespace xzncit\core\message;


class Raw extends Message {

    public function __construct(string $content=""){
        $this->message = $content;
    }

    public function send(){
        return $this->message;
    }

}