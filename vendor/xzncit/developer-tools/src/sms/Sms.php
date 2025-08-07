<?php


namespace xzncit\sms;

use xzncit\core\Service;

/**
 * class Sms
 *
 * @property \xzncit\sms\Aliyun\Aliyun                                         $aliyun
 */
class Sms extends Service{

    /**
     * @var string[]
     */
    protected $providers = [
        "aliyun"    =>  Aliyun\ProviderService::class
    ];

    /**
     * Wechat constructor.
     * @param array $config
     */
    public function __construct(array $config){
        parent::__construct($config);
    }

}