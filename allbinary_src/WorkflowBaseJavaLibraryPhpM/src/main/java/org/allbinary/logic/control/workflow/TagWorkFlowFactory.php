<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\control\workflow;

class TagWorkFlowFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TagWorkFlowFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TagWorkFlowFactory) {
            return;
        }
        self::$jci_TagWorkFlowFactory = true;
        self::$instance = (new \org\allbinary\logic\control\workflow\TagWorkFlowFactory())->jinit_TagWorkFlowFactory_0();
    }

    public function initFields_TagWorkFlowFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TagWorkFlowFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TagWorkFlowFactory();
        return $this;
    }
    public function getInstance_3($abeClientInformation, $propertiesHashMap, $pageContext) {
        try {
            $workFlowClassName = $propertiesHashMap->get_1(\org\allbinary\business\DynamicObjectData::$NAME);
            $params = \JR::newArray(2, null);
            $classes = \JR::newArray(2, null);
            $classes[0] = \JR::getClass($propertiesHashMap);
            $classes[1] = \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getClass_2($abeClientInformation, 'javax.servlet.jsp.PageContext');
            $params[0] = $propertiesHashMap;
            $params[1] = $pageContext;
            return \org\allbinary\logic\system\loader\AbeFactory::getInstance_0()->getInstance_4($abeClientInformation, $workFlowClassName, $classes, $params);
        } catch (\Throwable $jxN69677) {
            $jcN69677 = \JR::caught($jxN69677);
            if (($jcN69677 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69677;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $workFlowClassName = $propertiesHashMap->get_1(\org\allbinary\business\DynamicObjectData::$NAME);
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Failed To Get Instance: ');
                $stringBuffer->append_1($workFlowClassName);
                $stringBuffer->append_1('->');
                $stringBuffer->append_1(\JR::getClass(self::$instance)->getName_0());
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else if (($jcN69677 instanceof \java\lang\Exception)) {
                $e = $jcN69677;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $workFlowClassName = $propertiesHashMap->get_1(\org\allbinary\business\DynamicObjectData::$NAME);
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Failed To Get Instance: ');
                $stringBuffer->append_1($workFlowClassName);
                $stringBuffer->append_1('->');
                $stringBuffer->append_1(\JR::getClass(self::$instance)->getName_0());
                $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, $commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69677;
            }
        }
    }
}

\org\allbinary\logic\control\workflow\TagWorkFlowFactory::jclinit();

