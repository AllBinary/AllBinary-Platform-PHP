<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoHttp extends \org\allbinary\logic\visual\transform\info\TransformInfo implements \org\allbinary\logic\visual\transform\info\TransformInfoHttpInterface {
    public $logUtil = null;
    public $abContext = null;
    public static $jci_TransformInfoHttp = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoHttp) {
            return;
        }
        self::$jci_TransformInfoHttp = true;
    }

    public function initFields_TransformInfoHttp() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoHttp_3_HashMap_PageContext_boolean($propertiesHashMap, $pageContext, $crud) {
        $this->jinit_TransformInfo_0();
        $this->initFields_TransformInfoHttp();
        $this->abContext = (new \org\allbinary\business\context\AbContext())->jinit_AbContext_2($propertiesHashMap, $pageContext);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Properties HashMap: ' . \JR::s($propertiesHashMap->toString_0())), $this, 'Constructor(HashMap, PageContext, boolean)');
        }
        $this->override_1($propertiesHashMap);
        return $this;
    }
    public function jinit_TransformInfoHttp_3_HttpServletRequest_HashMap_PageContext($request, $propertiesHashMap, $pageContext) {
        $this->jinit_TransformInfo_0();
        $this->initFields_TransformInfoHttp();
        $this->abContext = (new \org\allbinary\business\context\AbContext())->jinit_AbContext_2($propertiesHashMap, $pageContext);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Properties HashMap: ' . \JR::s($propertiesHashMap->toString_0())), $this, 'Constructor(HttpServletRequest, HashMap, PageContext)');
        }
        $this->set_1((new \org\allbinary\logic\communication\http\request\RequestParams())->jinit_RequestParams_1($request)->toHashMap_0());
        $this->override_1($propertiesHashMap);
        return $this;
    }
    public function jinit_TransformInfoHttp_3_HashMap_HashMap_PageContext($databaseHashMap, $propertiesHashMap, $pageContext) {
        $this->jinit_TransformInfo_0();
        $this->initFields_TransformInfoHttp();
        $this->abContext = (new \org\allbinary\business\context\AbContext())->jinit_AbContext_2($propertiesHashMap, $pageContext);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Properties HashMap: ' . \JR::s($propertiesHashMap->toString_0())), $this, 'Constructor(HashMap, HashMap, PageContext)');
        }
        $this->set_1($databaseHashMap);
        return $this;
    }
    public function jinit_TransformInfoHttp_2($propertiesHashMap, $pageContext) {
        $this->jinit_TransformInfo_0();
        $this->initFields_TransformInfoHttp();
        $this->abContext = (new \org\allbinary\business\context\AbContext())->jinit_AbContext_2($propertiesHashMap, $pageContext);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Properties HashMap: ' . \JR::s($propertiesHashMap->toString_0())), $this, 'Constructor(HashMap, PageContext)');
        }
        $this->set_1($propertiesHashMap);
        return $this;
    }
    public function jinit_TransformInfoHttp_1($parentViewOfThisTransformInfoInterface) {
        $this->jinit_TransformInfo_0();
        $this->initFields_TransformInfoHttp();
        $this->abContext = (new \org\allbinary\business\context\AbContext())->jinit_AbContext_2($parentViewOfThisTransformInfoInterface->getPropertiesHashMap_0(), $parentViewOfThisTransformInfoInterface->getPageContext_0());
        return $this;
    }
    public function set_1($hashMap) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Properties HashMap: ' . \JR::s($hashMap->toString_0())), $this, 'set()');
        }
        $transformInfoData = \org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0();
        $this->setName_1($hashMap->get_1($transformInfoData->NAME));
        $this->setStoreName_1($hashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME));
        $this->setObjectFile_1($hashMap->get_1($transformInfoData->OBJECTFILENAME));
        $this->setObject_1($hashMap->get_1($transformInfoData->OBJECT));
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        $objectConfigString = $hashMap->get_1($transformInfoData->OBJECTCONFIG);
        if ($stringValidationUtil->isValidRequired_3($objectConfigString, 10, \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB)) {
            $this->setObjectConfig_1($objectConfigString);
        } else {
            $this->setObjectConfig_1((new \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfig())->jinit_TransformInfoObjectConfig_1($this)->toString_0());
        }
        if ((!$stringValidationUtil->isEmpty_1($hashMap->get_1($transformInfoData->OBJECTCONFIGFILENAME)))) {
            $this->setObjectConfigFile_1($hashMap->get_1($transformInfoData->OBJECTCONFIGFILENAME));
        }
        $this->setTemplateFile_1($hashMap->get_1($transformInfoData->TEMPLATEFILENAME));
        $this->setTemplate_1($hashMap->get_1($transformInfoData->TEMPLATE));
        $this->setDataFile_1($hashMap->get_1($transformInfoData->DATAFILENAME));
        $this->setData_1($hashMap->get_1($transformInfoData->DATA));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORY)) {
            $this->logUtil->putF_3($this->log_0(), $this, 'set()');
        }
    }
    public function getWeblisketSession_0() {
        return $this->abContext->getWeblisketSession_0();
    }
    public function getPageContext_0() {
        return $this->abContext->getPageContext_0();
    }
    public function getPropertiesHashMap_0() {
        return $this->abContext->getPropertiesHashMap_0();
    }
    public function getTemplateFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH)), $this->getTemplateFile_0());
    }
    public function getObjectConfigFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH)), $this->getObjectConfigFile_0());
    }
    public function getDataFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH)), $this->getDataFile_0());
    }
    public function jinit_TransformInfoHttp_3($a1, $a2, $a3) {
        if (\JR::isA($a1, 'HashMap') && \JR::isA($a2, 'PageContext') && \JR::isBool($a3)) {
            return $this->jinit_TransformInfoHttp_3_HashMap_PageContext_boolean($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'HttpServletRequest') && \JR::isA($a2, 'HashMap') && \JR::isA($a3, 'PageContext')) {
            return $this->jinit_TransformInfoHttp_3_HttpServletRequest_HashMap_PageContext($a1, $a2, $a3);
        }
        if (\JR::isA($a1, 'HashMap') && \JR::isA($a2, 'HashMap') && \JR::isA($a3, 'PageContext')) {
            return $this->jinit_TransformInfoHttp_3_HashMap_HashMap_PageContext($a1, $a2, $a3);
        }
        return $this->jinit_TransformInfoHttp_3_HashMap_PageContext_boolean($a1, $a2, $a3);
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoHttp::jclinit();

