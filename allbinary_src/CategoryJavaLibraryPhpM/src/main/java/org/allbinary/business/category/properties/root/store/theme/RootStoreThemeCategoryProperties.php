<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\category\properties\root\store\theme;

class RootStoreThemeCategoryProperties extends \org\allbinary\business\category\properties\root\store\RootStoreCategoryProperties {
    public static $jci_RootStoreThemeCategoryProperties = false;

    public static function jclinit() {
        if (self::$jci_RootStoreThemeCategoryProperties) {
            return;
        }
        self::$jci_RootStoreThemeCategoryProperties = true;
    }

    public function initFields_RootStoreThemeCategoryProperties() {
        return $this;
    }
    public function jinit_RootStoreThemeCategoryProperties_1($transformInfoInterface) {
        $this->jinit_RootStoreCategoryProperties_1($transformInfoInterface);
        $this->initFields_RootStoreThemeCategoryProperties();
        return $this;
    }
    public function jinit_RootStoreThemeCategoryProperties_2_TransformInfoInterface_AbPath($transformInfoInterface, $abPath) {
        $this->jinit_RootStoreCategoryProperties_2($transformInfoInterface, $abPath);
        $this->initFields_RootStoreThemeCategoryProperties();
        return $this;
    }
    public function jinit_RootStoreThemeCategoryProperties_2_TransformInfoInterface_Node($transformInfoInterface, $node) {
        $this->jinit_RootStoreCategoryProperties_2($transformInfoInterface, $node);
        $this->initFields_RootStoreThemeCategoryProperties();
        return $this;
    }
    public function jinit_RootStoreThemeCategoryProperties_2_TransformInfoInterface_HashMap($transformInfoInterface, $categoryPropertiesHashMap) {
        $this->jinit_RootStoreCategoryProperties_2($transformInfoInterface, $categoryPropertiesHashMap);
        $this->initFields_RootStoreThemeCategoryProperties();
        return $this;
    }
    public function initPath_0() {
        $transformInfoHttpStoreInterface = $this->transformInfoInterface;
        $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($transformInfoHttpStoreInterface->getStoreName_0());
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
        $stringBuffer->append_1($storeFrontInterface->getName_0());
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->THEMEPATH);
        $abPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($stringBuffer->toString_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $httpServletRequest = $transformInfoHttpStoreInterface->getPageContext_0()->getRequest_0();
        $this->webAppAbPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::str($httpServletRequest->getContextPath_0()) . \JR::s($abPath->toString_0())), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        $this->setRootFilePath_1((new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2((\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s($abPath->toString_0())), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING));
    }
    public function jinit_RootStoreThemeCategoryProperties_2($a1, $a2) {
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'AbPath')) {
            return $this->jinit_RootStoreThemeCategoryProperties_2_TransformInfoInterface_AbPath($a1, $a2);
        }
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'Node')) {
            return $this->jinit_RootStoreThemeCategoryProperties_2_TransformInfoInterface_Node($a1, $a2);
        }
        if (\JR::isA($a1, 'TransformInfoInterface') && \JR::isA($a2, 'HashMap')) {
            return $this->jinit_RootStoreThemeCategoryProperties_2_TransformInfoInterface_HashMap($a1, $a2);
        }
        return $this->jinit_RootStoreThemeCategoryProperties_2_TransformInfoInterface_AbPath($a1, $a2);
    }
}

\org\allbinary\business\category\properties\root\store\theme\RootStoreThemeCategoryProperties::jclinit();

