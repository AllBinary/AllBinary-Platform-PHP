<?php
// Generated Code Do Not Modify
namespace tags;

class PropertiesTag extends \tags\CommandTag {
    public $logUtil = null;
    public $propertiesHashMap = null;
    public static $jci_PropertiesTag = false;

    public static function jclinit() {
        if (self::$jci_PropertiesTag) {
            return;
        }
        self::$jci_PropertiesTag = true;
    }

    public function initFields_PropertiesTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PropertiesTag_0() {
        $this->jinit_CommandTag_0();
        $this->initFields_PropertiesTag();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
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
        return static::$EVAL_PAGE;
    }
}

\tags\PropertiesTag::jclinit();

