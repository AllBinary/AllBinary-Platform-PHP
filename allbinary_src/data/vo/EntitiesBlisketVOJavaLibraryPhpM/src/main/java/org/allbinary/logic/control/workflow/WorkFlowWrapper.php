<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\workflow;

class WorkFlowWrapper extends \java\lang\Object_ implements \org\allbinary\logic\control\workflow\WorkFlowInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $anyType = null;
    public static $jci_WorkFlowWrapper = false;

    public static function jclinit() {
        if (self::$jci_WorkFlowWrapper) {
            return;
        }
        self::$jci_WorkFlowWrapper = true;
    }

    public function initFields_WorkFlowWrapper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_WorkFlowWrapper_1($anyType) {
        $this->jinit_Object_0();
        $this->initFields_WorkFlowWrapper();
        $this->anyType = $anyType;
        return $this;
    }
    public function getWorkFlowObject_0() {
        return $this->anyType;
    }
    public function getName_0() {
        try {
            $helperClass = \JR::getClass($this->anyType);
            $method = $helperClass->getMethod_2('getName', null);
            $result = $method->invoke_2($this->anyType, null);
            return $result;
        } catch (\Throwable $jxN69523) {
            $jcN69523 = \JR::caught($jxN69523);
            if (($jcN69523 instanceof \java\lang\Exception)) {
                $e = $jcN69523;
            $error = 'Reflection Exception';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getName()', $e);
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($error));
            } else {
                throw $jxN69523;
            }
        }
    }
    public function getStoreName_0() {
        try {
            $helperClass = \JR::getClass($this->anyType);
            $method = $helperClass->getMethod_2('getStoreName', null);
            $result = $method->invoke_2($this->anyType, null);
            return $result;
        } catch (\Throwable $jxN69970) {
            $jcN69970 = \JR::caught($jxN69970);
            if (($jcN69970 instanceof \java\lang\Exception)) {
                $e = $jcN69970;
            $error = 'Reflection Exception';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getStoreName()', $e);
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($error));
            } else {
                throw $jxN69970;
            }
        }
    }
    public function process_0() {
        try {
            $helperClass = \JR::getClass($this->anyType);
            $method = $helperClass->getMethod_2($this->commonStrings->PROCESS, null);
            $result = $method->invoke_2($this->anyType, null);
            return $result;
        } catch (\Throwable $jxN70417) {
            $jcN70417 = \JR::caught($jxN70417);
            if (($jcN70417 instanceof \java\lang\Exception)) {
                $e = $jcN70417;
            $error = 'Reflection Exception';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($error));
            } else {
                throw $jxN70417;
            }
        }
    }
}

\org\allbinary\logic\control\workflow\WorkFlowWrapper::jclinit();

