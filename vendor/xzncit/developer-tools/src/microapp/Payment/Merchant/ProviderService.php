<?php


namespace xzncit\microapp\Payment\Merchant;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['merchant']) && $app['merchant'] = function ($app) {
            return new Merchant($app);
        };
    }

}