<?php


namespace xzncit\mini\RiskControl;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['risk_control']) && $app['risk_control'] = function ($app) {
            return new RiskControl($app);
        };
    }

}