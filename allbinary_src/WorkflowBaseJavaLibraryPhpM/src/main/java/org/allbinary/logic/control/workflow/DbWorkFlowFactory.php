<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\workflow;

class DbWorkFlowFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_DbWorkFlowFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_DbWorkFlowFactory) {
            return;
        }
        self::$jci_DbWorkFlowFactory = true;
        self::$instance = (new \org\allbinary\logic\control\workflow\DbWorkFlowFactory())->jinit_DbWorkFlowFactory_0();
    }

    public function initFields_DbWorkFlowFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_DbWorkFlowFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_DbWorkFlowFactory();
        return $this;
    }
    public function getInstance_2($abeClientInformation, $hashMap) {
        try {
            $className = $hashMap->get_1(\org\allbinary\business\DynamicObjectData::$NAME);
            $params = \JR::newArray(1, null);
            $classes = \JR::newArray(1, null);
            $classes[0] = \JR::getClass($hashMap);
            $params[0] = $hashMap;
            $anyType = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_4($abeClientInformation, $className, $classes, $params);
            return (new \org\allbinary\logic\control\workflow\WorkFlowWrapper())->jinit_WorkFlowWrapper_1($anyType);
        } catch (\Throwable $jxN69672) {
            $jcN69672 = \JR::caught($jxN69672);
            if (($jcN69672 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69672;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getInstance(HashMap)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN69672 instanceof \java\lang\Exception)) {
                $e = $jcN69672;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getInstance(HashMap)', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69672;
            }
        }
    }
}

\org\allbinary\logic\control\workflow\DbWorkFlowFactory::jclinit();

