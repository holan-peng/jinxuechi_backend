<?php

namespace mall\utils;

use mall\basic\Setting;
use think\facade\Config;
use think\facade\Request;
use think\facade\Db;

class Tool {

    public static function thumb($image="",$prefix=null,$root=false){
        $setting = Setting::get("upload");

        if(Request::domain() == "http://" || Request::domain() == "https://"){
            $domain = $root ? trim(env("web.app_web_url"),"/") : "";
        }else{
            $domain = $root ? trim(Request::domain(),"/") : "";
        }

        if(isset($setting["type"]) && $setting["type"] == 1){
            if(empty($image)){
                return $domain . "/static/images/default.jpg";
            }
            $image = substr($image,stripos($image,"uploads"));

            if(!empty($setting["domain"])){
                return trim($setting["domain"],"/") . "/" . trim($image,"/");
            }

            $protocol = !empty($setting["protocol"]) ? $setting["protocol"] : "auto";
            $url = "";
            if($protocol == "http" || $protocol == "https"){
                $url .= $protocol . "://";
            }else{
                $url .= "//";
            }

            $url .= $setting["bucket"] . "." . $setting["endpoint"] . ".aliyuncs.com/" . trim($image,"/");
            return $url;
        }

        if(empty($image) || !file_exists(trim($image,"/"))){
            // 在workerman的Event里使用时检测路径需要用绝对路径
            if(empty($image) || !file_exists(self::getRootPath() . "public/" . trim($image,"/"))){
                return $domain . "/static/images/default.jpg";
            }
        }

        $image = "/" . substr($image,stripos($image,"uploads"));
        return $domain . $image;
    }

    public static function removeContentAttr($content){
        return preg_replace([
            '/(<img [^<>]*?)width=.+?[\'|\"]/',
            '/(<img.*?)((height)=[\'"]+[0-9|%]+[\'"]+)/',
            '/(<img.*?)((style)=[\'"]+(.*?)+[\'"]+)/'
        ],['$1', '$1', '$1'],$content);
    }

    public static function replaceContentImage($content){
        $matches = [];
        preg_match_all('/<img([ ]+)src="([^\"]+)"/i', $content, $matches);
        $array = [];
        foreach($matches[2] as $val){
            if(!in_array($val,$array)){
                $array[] = $val;
                // $content = str_replace($val, trim(Request::domain(),'/') . '/' . trim($val,"/") . '" style="max-width: 100%; display: block; margin:0 auto;', $content);
                $content = str_replace($val, Tool::thumb($val,"",true) . '" style="max-width: 100%; display: block; margin:0 auto;', $content);
            }
        }

        return $content;
    }

    public static function descarte($arr, $tmp = []) {
        static $n_arr = [];
        foreach (array_shift($arr) as $v) {
            $tmp[] = $v;
            if ($arr) {
                self::descarte($arr, $tmp);
            } else {
                $n_arr[] = $tmp;
            }
            array_pop($tmp);
        }

        return $n_arr;
    }

    public static function getDirSize($directory) {
        if(!file_exists($directory)){
            return 0;
        }

        $dir_size = 0;
        if (($dir_handle = opendir($directory)) != false) {
            while (($filename = readdir($dir_handle)) != false) {
                if ($filename != '.' && $filename != '..') {
                    $subFile = $directory . '/' . $filename;
                    if (is_dir($subFile))
                        $dir_size += self::getDirSize($subFile);
                    if (is_file($subFile))
                        $dir_size += filesize($subFile);
                }
            }

            closedir($dir_handle);
            return $dir_size;
        }
    }

    public static function convert($size) {
        if($size == 0){
            return "0 Byte";
        }

        $unit = array('Byte', 'KB', 'MB', 'GB', 'TB', 'PB');
        return round($size / pow(1024, ($i = floor(log($size, 1024)))), 2) . ' ' . $unit[$i];
    }

    public static function deleteFile($file) {
        if (empty($file) || !file_exists($file)) {
            return false;
        }

        if (is_file($file)) {
            return unlink($file);
        }

        $ret = true;
        if (($handle = opendir($file)) != false) {
            while (($filename = readdir($handle)) != false) {
                if ($filename == '.' || $filename == '..') continue;
                if (!self::deleteFile($file . '/' . $filename)) $ret = false;
            }
        } else {
            $ret = false;
        }

        closedir($handle);
        if (file_exists($file) && !rmdir($file)) {
            $ret = false;
        }

        return $ret;
    }

    public static function getRandPrize($data) {
        $index = 0;
        $sum = array_sum($data);
        foreach ($data as $key => $item) {
            $num = mt_rand(1, $sum);
            if ($num <= $item) {
                $index = $key;
                break;
            } else {
                $sum -= $item;
            }
        }

        return $index;
    }

    public static function editor($content=""){
        if(empty($content)){
            return $content;
        }

        $runtime_path    = self::getRootPath();
        $path = $runtime_path . 'runtime/htmlpurifier/';
        if(!file_exists($path)){
            mkdir($path,0777,true);
        }

        $config = \HTMLPurifier_Config::createDefault();
        $config->set('Cache.SerializerPath',$path);
        $config->set('HTML.SafeEmbed',true);
        $config->set('HTML.SafeObject',true);
        $config->set('HTML.SafeIframe',true);
        $config->set('Output.FlashCompat',true);
        $config->set('Attr.EnableID',true);
        //$config->set('HTML.AllowedElements',array('div'=>true,'table'=>true,'tr'=>true,'td'=>true,'br'=>true));
        $config->set('Core.Encoding','UTF-8');
        $def = $config->getHTMLDefinition(true);
        $def->addAttribute('a', 'target', 'Enum#_blank,_self,_target,_top');
        $def->addAttribute('iframe', 'src',"URI");

        $purifier = new \HTMLPurifier($config);
        return $purifier->purify($content);
    }

    public static function prefix(){
        $config = Config::get("database");
        return $config["connections"][$config["default"]]["prefix"];
    }

    public static function moneyPrefix($price=0){
        return Config::get("base.money_prefix") . $price;
    }

    public static function getRootPath(): string {
        $path   = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR;
        return $path;
    }

    public static function odd($num){
        return (is_numeric($num)&($num&1));
    }

    public static function even($num){
        return (is_numeric($num)&(!($num&1)));
    }
    public static function getArea($province,$city,$area,$slash = '-'){
        $a = Db::name("area")->where("id",$province)->value("name");
        $b = Db::name("area")->where("id",$city)->value("name");
        $c = Db::name("area")->where("id",$area)->value("name");
        // return $a.$slash.$b.$slash.$c;
        return $b.$slash.$c;
    }
    
    public static function carModelShortName($name,$filter="款"){
        preg_match("/.*款?/",$name,$matches);
        return $matches[0];
    }
    
    /**
     * 转换国标，例如将国V转换为国五
     * @param string $guobiao
     * return string
     */
    public static function transGuoBiao($guobiao = ""){
        switch ($guobiao) {
            case '':
                return "";
                break;
            case "国V":
                return "国五";
                break;
            case "国VI":
                return "国六";
                break;
            case "国IV":
                return "国四";
                break;
            default:
                return "";
                break;
        }
    }
    
    
    
    /**
     * 返回门店类别
     */
    public static function storeTypes(){
        return ["直营店","形象店","合作店"];
    }
    
        /**
     * 计算两点之间的距离
     * @param $lng1 经度1
     * @param $lat1 纬度1
     * @param $lng2 经度2
     * @param $lat2 纬度2
     * @param int $unit m，km
     * @param int $decimal 位数
     * @return float
     */
    public static function getDistance($lng1, $lat1, $lng2, $lat2, $unit = 2, $decimal = 2)
    {
         $lng1 = round($lng1,6);
        $lat1 = round($lat1,6);
        $lng2 = round($lng2,6);
        $lat2 = round($lat2,6);
    
        $EARTH_RADIUS = 6370.996; // 地球半径系数
        $PI           = 3.1415926535898;
    
        $radLat1 = $lat1 * $PI / 180.0;
        $radLat2 = $lat2 * $PI / 180.0;
    
        $radLng1 = $lng1 * $PI / 180.0;
        $radLng2 = $lng2 * $PI / 180.0;
    
        $a = $radLat1 - $radLat2;
        $b = $radLng1 - $radLng2;
    
        $distance = 2 * asin(sqrt(pow(sin($a / 2), 2) + cos($radLat1) * cos($radLat2) * pow(sin($b / 2), 2)));
        $distance = $distance * $EARTH_RADIUS * 1000;
    
        if ($unit === 2) {
            $distance /= 1000;
        }
    
        return round($distance, $decimal);
    }
}