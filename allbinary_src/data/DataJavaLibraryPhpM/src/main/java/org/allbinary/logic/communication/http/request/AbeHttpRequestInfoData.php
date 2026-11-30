<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request;

class AbeHttpRequestInfoData extends \java\lang\Object_ {
    public $HTTP_USER_AGENT = null;
    public $REMOTE_ADDRESS = null;
    public $REMOTE_HOST = null;
    public $REMOTE_HOST_BY_ADDRESS = null;
    public $REMOTE_PORT = null;
    public $REQUEST_FILE_PATH = null;
    public static $jci_AbeHttpRequestInfoData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_AbeHttpRequestInfoData) {
            return;
        }
        self::$jci_AbeHttpRequestInfoData = true;
        self::$instance = (new \org\allbinary\logic\communication\http\request\AbeHttpRequestInfoData())->jinit_AbeHttpRequestInfoData_0();
    }

    public function initFields_AbeHttpRequestInfoData() {
        $this->HTTP_USER_AGENT = 'HTTP_USER_AGENT';
        $this->REMOTE_ADDRESS = 'REMOTE_ADDRESS';
        $this->REMOTE_HOST = 'REMOTE_HOST';
        $this->REMOTE_HOST_BY_ADDRESS = 'REMOTE_HOST_BY_ADDRESS';
        $this->REMOTE_PORT = 'REMOTE_PORT';
        $this->REQUEST_FILE_PATH = 'REQUEST_FILE_PATH';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_AbeHttpRequestInfoData_0() {
        $this->jinit_Object_0();
        $this->initFields_AbeHttpRequestInfoData();
        return $this;
    }
}

\org\allbinary\logic\communication\http\request\AbeHttpRequestInfoData::jclinit();

