<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\workflow;

class StoreTagWorkFlowFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_StoreTagWorkFlowFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StoreTagWorkFlowFactory) {
            return;
        }
        self::$jci_StoreTagWorkFlowFactory = true;
        self::$instance = (new \org\allbinary\logic\control\workflow\StoreTagWorkFlowFactory())->jinit_StoreTagWorkFlowFactory_0();
    }

    public function initFields_StoreTagWorkFlowFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StoreTagWorkFlowFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_StoreTagWorkFlowFactory();
        return $this;
    }
    public function getInstance_3($abeClientInformation, $propertiesHashMap, $pageContext) {
        try {
            $workFlowClassName = $propertiesHashMap->get_1(\org\allbinary\business\DynamicObjectData::$NAME);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Creating WorkFlow: ');
                $stringBuffer->append_1($workFlowClassName);
                $stringBuffer->append_1('->');
                $stringBuffer->append_1(\JR::getClass(self::$instance)->getName_0());
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $commonStrings->GET_INSTANCE);
            }
            $params = \JR::newArray(2, null);
            $classes = \JR::newArray(2, null);
            $classes[0] = \JR::getClass($propertiesHashMap);
            $classes[1] = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getClass_2($abeClientInformation, 'javax.servlet.jsp.PageContext');
            $params[0] = $propertiesHashMap;
            $params[1] = $pageContext;
            return \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_4($abeClientInformation, $workFlowClassName, $classes, $params);
        } catch (\Throwable $jxN69691) {
            $jcN69691 = \JR::caught($jxN69691);
            if (($jcN69691 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69691;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $workFlowClassName = $propertiesHashMap->get_1(\org\allbinary\business\DynamicObjectData::$NAME);
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Error Creating WorkFlow: ');
                $stringBuffer->append_1($workFlowClassName);
                $stringBuffer->append_1('->');
                $stringBuffer->append_1(\JR::getClass(self::$instance)->getName_0());
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else if (($jcN69691 instanceof \java\lang\Exception)) {
                $e = $jcN69691;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $workFlowClassName = $propertiesHashMap->get_1(\org\allbinary\business\DynamicObjectData::$NAME);
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Error Creating WorkFlow: ');
                $stringBuffer->append_1($workFlowClassName);
                $stringBuffer->append_1('->');
                $stringBuffer->append_1(\JR::getClass(self::$instance)->getName_0());
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69691;
            }
        }
    }
}

\org\allbinary\logic\control\workflow\StoreTagWorkFlowFactory::jclinit();

