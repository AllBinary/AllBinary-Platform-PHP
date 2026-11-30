<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform;

class TransformFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_TransformFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformFactory) {
            return;
        }
        self::$jci_TransformFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\TransformFactory())->jinit_TransformFactory_0();
    }

    public function initFields_TransformFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformFactory();
        return $this;
    }
    public function getInstance_3_AbeClientInformationInterface_String_TransformInfoInterface($abeClientInformation, $viewName, $ownerTransformInfoInterface) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3(('Creating Transform: ' . \JR::s($viewName)), $this, $this->commonStrings->GET_INSTANCE);
            }
            $ownerTransformInfoHttpInterface = $ownerTransformInfoInterface;
            $transformInfoEntity = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
            $transformInfoInterface = $transformInfoEntity->get_3($viewName, $ownerTransformInfoHttpInterface->getPropertiesHashMap_0(), $ownerTransformInfoHttpInterface->getPageContext_0());
            if (($transformInfoInterface === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View In DB: ' . \JR::s($viewName))));
            }
            $transformInfoInterface->setChild_0();
            $anyType = \org\allbinary\logic\visual\transform\info\TransformInfoObjectFactory::getInstance_0()->getInstance_2($abeClientInformation, $transformInfoInterface);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3(('Created Transform: ' . \JR::s($viewName)), $this, $this->commonStrings->GET_INSTANCE);
            }
            return $anyType;
        } catch (\Throwable $jxN73366) {
            $jcN73366 = \JR::caught($jxN73366);
            if (($jcN73366 instanceof \java\lang\Exception)) {
                $e = $jcN73366;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN73366;
            }
        }
    }
    public function getInstance_3_AbeClientInformationInterface_HashMap_PageContext($abeClientInformation, $propertiesHashMap, $pageContext) {
        try {
            $transformInfoData = \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3(('Creating Transform: ' . \JR::str($propertiesHashMap->get_1($transformInfoData->NAME))), $this, $this->commonStrings->GET_INSTANCE);
            }
            $transformInfoEntity = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
            $transformInfoInterface = $transformInfoEntity->get_3($propertiesHashMap->get_1($transformInfoData->NAME), $propertiesHashMap, $pageContext);
            if (($transformInfoInterface !== null)) {
                $transformInfoInterface->override_1($propertiesHashMap);
            } else {
                $transformInfoInterface = \org\allbinary\logic\visual\transform\info\TransformInfoHttpFactory::getInstance_2($propertiesHashMap, $pageContext);
            }
            $anyType = \org\allbinary\logic\visual\transform\info\TransformInfoObjectFactory::getInstance_0()->getInstance_2($abeClientInformation, $transformInfoInterface);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3(('Created Transform: ' . \JR::str($propertiesHashMap->get_1($transformInfoData->NAME))), $this, $this->commonStrings->GET_INSTANCE);
            }
            return $anyType;
        } catch (\Throwable $jxN74297) {
            $jcN74297 = \JR::caught($jxN74297);
            if (($jcN74297 instanceof \java\lang\Exception)) {
                $e = $jcN74297;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('Failed To Get Instance: ');
                $stringBuffer->append_1($propertiesHashMap->get_1(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME));
                $stringBuffer->append_1('->TransformFactory');
                $this->logUtil->put_4($stringBuffer->toString_0(), $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN74297;
            }
        }
    }
    public function getInstance_2($abeClientInformation, $transformInfoInterface) {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3(('Creating Transform: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'getInstance(TransformInfoInterface)');
            }
            $anyType = \org\allbinary\logic\visual\transform\info\TransformInfoObjectFactory::getInstance_0()->getInstance_2($abeClientInformation, $transformInfoInterface);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
                $this->logUtil->putF_3(('Created Transform: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'getInstance(TransformInfoInterface)');
            }
            return $anyType;
        } catch (\Throwable $jxN75528) {
            $jcN75528 = \JR::caught($jxN75528);
            if (($jcN75528 instanceof \java\lang\Exception)) {
                $e = $jcN75528;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getInstance(TransformInfoInterface)', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN75528;
            }
        }
    }
    public function getInstance_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isStr($a2) && \JR::isA($a3, 'TransformInfoInterface')) {
            return $this->getInstance_3_AbeClientInformationInterface_String_TransformInfoInterface($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'AbeClientInformationInterface') && \JR::isA($a2, 'HashMap') && \JR::isA($a3, 'PageContext')) {
            return $this->getInstance_3_AbeClientInformationInterface_HashMap_PageContext($a1, $a2, $a3);
        }
        return $this->getInstance_3_AbeClientInformationInterface_String_TransformInfoInterface($a1, $a2, $a3);
    }
}

\org\allbinary\logic\visual\transform\TransformFactory::jclinit();

