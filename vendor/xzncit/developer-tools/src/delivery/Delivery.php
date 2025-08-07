<?php


namespace xzncit\delivery;

use xzncit\core\Service;

/**
 * class Payment
 *
 * @property \xzncit\delivery\Aliyun\Aliyun                                         $aliyun
 */
class Delivery extends Service {

    /**
     * @var string[]
     */
    protected $providers = [
        "aliyun"    => Aliyun\ProviderService::class
    ];

    /**
     * Wechat constructor.
     * @param array $config
     */
    public function __construct(array $config){
        parent::__construct($config);
    }

}