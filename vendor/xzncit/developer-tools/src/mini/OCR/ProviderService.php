<?php


namespace xzncit\mini\OCR;

use Pimple\Container;
use Pimple\ServiceProviderInterface;

class ProviderService implements ServiceProviderInterface{

    public function register(Container $app){
        !isset($app['ocr']) && $app['ocr'] = function ($app) {
            return new OCR($app);
        };
    }

}