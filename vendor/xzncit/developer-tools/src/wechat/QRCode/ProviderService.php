<?php


namespace xzncit\wechat\QRCode;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['qr_code']) && $app['qr_code'] = function ($app) {
            return new QRCode($app);
        };
    }

}