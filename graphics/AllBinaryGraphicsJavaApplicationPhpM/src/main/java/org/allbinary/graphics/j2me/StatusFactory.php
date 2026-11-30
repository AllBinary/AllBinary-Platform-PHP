<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me;

class StatusFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $SETSTATUS = null;
    public $STATUS_LABEL = null;
    public static $jci_StatusFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StatusFactory) {
            return;
        }
        self::$jci_StatusFactory = true;
        self::$instance = (new \org\allbinary\graphics\j2me\StatusFactory())->jinit_StatusFactory_0();
    }

    public function initFields_StatusFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->SETSTATUS = 'setStatus';
        $this->STATUS_LABEL = 'Status: ';
        return $this;
    }

    public function jinit_StatusFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StatusFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function setStatusNoLog_1($status) {
        \org\allbinary\graphics\j2me\MyFrame::$statusJLabel->setText_1($status);
    }
    public function setStatus_1($status) {
        $this->setStatusNoLog_1($status);
        $this->logUtil->putF_3((\JR::s($this->STATUS_LABEL) . \JR::s($status)), $this, $this->SETSTATUS);
    }
}

\org\allbinary\graphics\j2me\StatusFactory::jclinit();

