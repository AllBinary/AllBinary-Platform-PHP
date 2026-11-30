<?php
// Generated Code Do Not Modify
namespace workflows\template\data;

class Properties extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $propertiesHashMap = null;
    public static $jci_Properties = false;

    public static function jclinit() {
        if (self::$jci_Properties) {
            return;
        }
        self::$jci_Properties = true;
    }

    public function initFields_Properties() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_Properties_0() {
        $this->jinit_Object_0();
        $this->initFields_Properties();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3('Start/Tag', $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $this;
    }
    public function getPropertiesHashMap_0() {
        return $this->propertiesHashMap;
    }
    public function doEndTag_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3('Tag Ended', $this, 'doEndTag');
        }
        $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return \javax\servlet\jsp\tagext\TagSupport::$EVAL_PAGE;
    }
}

\workflows\template\data\Properties::jclinit();

