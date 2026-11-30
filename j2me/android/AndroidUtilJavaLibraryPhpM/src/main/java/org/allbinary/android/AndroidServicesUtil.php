<?php
// Generated Code Do Not Modify
namespace org\allbinary\android;

class AndroidServicesUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $resourceUtil = null;
    public $SERVICE_LIMIT_MAX = 0;
    public $IS_SERVICE_RUNNING = null;
    public $SERVICE_NOT_FOUND_RUNNING = null;
    public static $jci_AndroidServicesUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AndroidServicesUtil) {
            return;
        }
        self::$jci_AndroidServicesUtil = true;
        self::$instance = (new \org\allbinary\android\AndroidServicesUtil())->jinit_AndroidServicesUtil_0();
    }

    public function initFields_AndroidServicesUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->resourceUtil = \org\allbinary\data\resource\ResourceUtil::getInstance_0();
        $this->SERVICE_LIMIT_MAX = 1000;
        $this->IS_SERVICE_RUNNING = 'isServiceRunning';
        $this->SERVICE_NOT_FOUND_RUNNING = 'Service not found Running: ';
        return $this;
    }

    public function jinit_AndroidServicesUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_AndroidServicesUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function isServiceRunning_1($name) {
        $activityManager = $this->resourceUtil->getContext_0()->getSystemService_1(\android\content\Context::$ACTIVITY_SERVICE);
        $runningServicesList = $activityManager->getRunningServices_1($this->SERVICE_LIMIT_MAX);
        $runningServiceInfo = null;
        $serviceComponent = null;
        $serviceName = null;
        $size = $runningServicesList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $runningServiceInfo = $runningServicesList->get_1($index);
            $serviceComponent = $runningServiceInfo->service;
            $serviceName = $serviceComponent->toString_0();
            if ((\JS::indexOf_1($serviceName, $name) >= 0)) {
                return true;
            }
        }
        $this->logUtil->putF_3((\JR::s($this->SERVICE_NOT_FOUND_RUNNING) . \JR::s($name)), $this, $this->IS_SERVICE_RUNNING);
        return false;
    }
}

\org\allbinary\android\AndroidServicesUtil::jclinit();

