<?php

namespace xzncit\microapp\QRCode;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface {

    public function register(Container $app){
        !isset($app['qrcode']) && $app['qrcode'] = function ($app) {
            return new QRCode($app);
        };
    }

}