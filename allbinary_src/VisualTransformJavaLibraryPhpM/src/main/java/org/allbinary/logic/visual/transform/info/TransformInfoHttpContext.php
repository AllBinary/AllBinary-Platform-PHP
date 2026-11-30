<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoHttpContext extends \org\allbinary\logic\visual\transform\info\TransformInfoHttp {
    public $logUtil = null;
    public static $jci_TransformInfoHttpContext = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoHttpContext) {
            return;
        }
        self::$jci_TransformInfoHttpContext = true;
    }

    public function initFields_TransformInfoHttpContext() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoHttpContext_3($databaseHashMap, $propertiesHashMap, $pageContext) {
        $this->jinit_TransformInfoHttp_3($databaseHashMap, $propertiesHashMap, $pageContext);
        $this->initFields_TransformInfoHttpContext();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Database HashMap: ');
            $stringBuffer->append_1($databaseHashMap->toString_0());
            $stringBuffer->append_1("\nProperties HashMap: ");
            $stringBuffer->append_1($propertiesHashMap->toString_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->setStoreName_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        return $this;
    }
    public function jinit_TransformInfoHttpContext_2($propertiesHashMap, $pageContext) {
        $this->jinit_TransformInfoHttp_2($propertiesHashMap, $pageContext);
        $this->initFields_TransformInfoHttpContext();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Properties HashMap: ' . \JR::s($propertiesHashMap->toString_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->setStoreName_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        return $this;
    }
    public function getPath_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getMainPath_0());
        $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->XSLPATH);
        $stringBuffer->append_1(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->INSTALLPATH);
        $stringBuffer->append_1($this->getStoreName_0());
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        return $stringBuffer->toString_0();
    }
    public function getTemplateFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($this->getPath_0(), $this->getTemplateFile_0());
    }
    public function getObjectConfigFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($this->getPath_0(), $this->getObjectConfigFile_0());
    }
    public function getDataFilePath_0() {
        return (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($this->getPath_0(), $this->getDataFile_0());
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoHttpContext::jclinit();

