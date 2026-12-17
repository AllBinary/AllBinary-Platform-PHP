<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\workflow;

class NewWorkFlowFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_NewWorkFlowFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NewWorkFlowFactory) {
            return;
        }
        self::$jci_NewWorkFlowFactory = true;
        self::$instance = (new \org\allbinary\logic\control\workflow\NewWorkFlowFactory())->jinit_NewWorkFlowFactory_0();
    }

    public function initFields_NewWorkFlowFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_NewWorkFlowFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_NewWorkFlowFactory();
        return $this;
    }
    public function getInstance_3($abeClientInformation, $hashMap, $pageContext) {
        try {
            $className = $hashMap->get_1(\org\allbinary\business\DynamicObjectData::$NAME);
            $params = \JR::newArray(2, null);
            $classes = \JR::newArray(2, null);
            $classes[0] = \JR::getClass($hashMap);
            $classes[1] = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getClass_2($abeClientInformation, 'javax.servlet.jsp.PageContext');
            $params[0] = $hashMap;
            $params[1] = $pageContext;
            $anyType = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_4($abeClientInformation, $className, $classes, $params);
            return (new \org\allbinary\logic\control\workflow\WorkFlowWrapper())->jinit_WorkFlowWrapper_1($anyType);
        } catch (\Throwable $jxN69845) {
            $jcN69845 = \JR::caught($jxN69845);
            if (($jcN69845 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69845;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getInstance(HashMap)', $e);
            }
            throw \JR::t($e);
            } else if (($jcN69845 instanceof \java\lang\Exception)) {
                $e = $jcN69845;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, 'getInstance(HashMap)', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69845;
            }
        }
    }
    public function getInstance_2($abeClientInformation, $className) {
        try {
            $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
            if ((($className !== null) && (\JS::compareTo_1($className, $stringUtil->EMPTY_STRING) != 0))) {
                $anyType = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_4($abeClientInformation, $className, null, null);
                return (new \org\allbinary\logic\control\workflow\WorkFlowWrapper())->jinit_WorkFlowWrapper_1($anyType);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No WorkFlow ClassName'));
            }
        } catch (\Throwable $jxN70954) {
            $jcN70954 = \JR::caught($jxN70954);
            if (($jcN70954 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70954;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else if (($jcN70954 instanceof \java\lang\Exception)) {
                $e = $jcN70954;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70954;
            }
        }
    }
}

\org\allbinary\logic\control\workflow\NewWorkFlowFactory::jclinit();

