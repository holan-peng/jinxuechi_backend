<?php


namespace mall\library\oss\aliyun;

use OSS\OssClient;
use OSS\Core\OssException;
use think\facade\Db;

class AliyunOssClient {

    private $accessKeyId = "";
    private $accessKeySecret = "";
    private $endpoint = "http://oss-cn-shenzhen.aliyuncs.com";
    private $bucket = "";
    private $client = null;
    private $info = null;

    public function __construct(){
        $result = Db::name("setting")->where("name","upload")->find();
        $data = json_decode($result["value"],true);
        if(empty($data)){
            throw new \Exception("AliyunOss 配置为空，请先前往系统->站点管理->上传设置");
        }

        if(empty($data["accessKeyId"])){
            throw new \Exception("AliyunOss【accessKeyId】字段不能为空");
        }

        if(empty($data["accessKeySecret"])){
            throw new \Exception("AliyunOss【accessKeySecret】字段不能为空");
        }

        if(empty($data["endpoint"])){
            throw new \Exception("AliyunOss【endpoint】字段不能为空");
        }

        if(empty($data["bucket"])){
            throw new \Exception("AliyunOss 存储空间不能为空");
        }

        $this->accessKeyId = $data["accessKeyId"];
        $this->accessKeySecret = $data["accessKeySecret"];
        $this->endpoint = "http://" . $data["endpoint"] . ".aliyuncs.com";
        $this->bucket = $data["bucket"];

        $this->client = new OssClient($this->accessKeyId, $this->accessKeySecret, $this->endpoint);
    }

    /**
     * 上传
     * @param $file
     * @return mixed
     */
    public function upload($file){
        $content = file_get_contents($file);
        $this->info = $this->client->putObject($this->bucket, $file, $content);
        return $this->info;
    }

    public function getFileInfo(){
        if(empty($this->info["info"]["url"])){
            throw new \Exception("您要查找的内容不存在");
        }

        return $this->info["info"]["url"];
    }

    /**
     * 下载
     * @param $object
     * @return mixed
     */
    public function download($object){
        return $this->client->getObject($this->bucket, $object);
    }

    /**
     * 删除
     * @param $object
     * @return mixed
     */
    public function remove($object){
        return $this->client->deleteObject($this->bucket, $object);
    }

    /**
     * 添加CNAME记录
     * @param $domain
     * @return null
     * @throws OssException
     */
    public function addDomain($domain){
        return $this->client->addBucketCname($this->bucket, $domain);
    }

    /**
     * 查看CNAME记录
     * @return \OSS\Model\CnameConfig
     * @throws OssException
     */
    public function getDomainList(){
        return $this->client->getBucketCname($this->bucket);
    }

    /**
     * 删除CNAME记录
     * @param $domain
     * @return null
     * @throws OssException
     */
    public function deleteDomain($domain){
        return $this->client->addBucketCname($this->bucket, $domain);
    }

}