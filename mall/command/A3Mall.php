<?php


namespace mall\command;

use app\common\model\system\Setting;
use think\console\Command;
use think\console\Input;
use think\console\input\Argument;
use think\console\input\Option;
use think\console\Output;
use think\Container;
use think\facade\Db;
use Workerman\Worker;

class A3Mall extends Command {

    protected $worker;

    protected $timer;

    protected $interval = 60;

    protected function configure(){
        $this->setName('task')
            ->addArgument('status', Argument::REQUIRED, 'start/stop/reload/status/connections')
            ->addOption('d', null, Option::VALUE_NONE, '是否以daemon(守护进程)方式运行')
            ->addOption('i', null, Option::VALUE_OPTIONAL, '多长时间执行一次，单位秒，支持小数，可以精确到0.001，即精确到毫秒级别。')
            ->setDescription('定时任务 start/stop/restart --d守护进程模式');
    }

    protected function initialize(Input $input, Output $output){
        global $argv;

        $this->worker = new Worker();
        Worker::$pidFile = app()->getRootPath().'runtime/task.pid';
        $this->worker->count = 1;

        if ($input->hasOption('i')){
            $this->interval = floatval($input->getOption('i'));
        }else{
            $setting = new Setting();
            $config = $setting->getConfigData("task");
            $this->interval = $config["unit"] ?: 60;
        }

        $argv[1] = $input->getArgument('status') ?: 'start';
        if ($input->hasOption('d')) {
            $argv[2] = '-d';
        } else {
            unset($argv[2]);
        }
    }

    protected function execute(Input $input, Output $output){
        $status = $input->getArgument('status') ?: 'start';

        switch($status){
            case "start":
                $this->worker->onWorkerStart = [$this, 'start'];
                Worker::runAll();
                break;
            case "stop":
                \Workerman\Lib\Timer::del($this->timer);
                Worker::stopAll();
                break;
        }
    }

    public function start(){
        $this->timer = \Workerman\Lib\Timer::add($this->interval, function () {
            try {
                $time = time();
                $condition = [['status', '=', '1'], ['exec_time', '<=', time()]];
                Db::name("system_queue")->where($condition)->chunk(100,function($users){
                    foreach ($users as $obj){
                        $class = __NAMESPACE__ . '\\' . $obj["command"];
                        $time = [0=>"days",1=>"hours",2=>"minute"];
                        $obj["exec_time"] = strtotime("+{$obj["value"]} " . $time[$obj["type"]] . " +59 seconds", time());
                        Container::getInstance()->invokeMethod($class, ["data"=>$obj], true);
                    }
                });
            } catch (\Throwable $e) {
                //file_put_contents(dirname(__FILE__).'/error.txt',$e->getMessage() . PHP_EOL,FILE_APPEND);
            } catch (\Exception $ex){  }
        });
    }

}