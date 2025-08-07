<?php


namespace mall\library\payment\alipay;

class AlipayException extends \Exception {

    private $raw;

    public function __construct($message = "", $code = 0, $data=[]){
        parent::__construct($message, $code,null);
        $this->raw = $data;
    }

    public function getRaw(){
        return $this->raw;
    }
}