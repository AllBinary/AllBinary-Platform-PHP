<?php
// Generated Code Do Not Modify
namespace tags;

class HelperTag extends \tags\PropertiesTag {
    public $logUtil = null;
    public $tagHelperFactoryInterface = null;
    public $anyType = null;
    public static $jci_HelperTag = false;

    public static function jclinit() {
        if (self::$jci_HelperTag) {
            return;
        }
        self::$jci_HelperTag = true;
    }

    public function initFields_HelperTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_HelperTag_1($tagHelperFactoryInterface) {
        $this->jinit_PropertiesTag_0();
        $this->initFields_HelperTag();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        }
        $this->tagHelperFactoryInterface = $tagHelperFactoryInterface;
        return $this;
    }
    public function setHelper_0() {
        if (($this->anyType === null)) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $this->logUtil->putF_3(("Creating TagHelper with: \n" . \JR::s(\JV::toString_0($this->getPropertiesHashMap_0()))), $this, 'doStartTag');
            }
            $this->anyType = $this->tagHelperFactoryInterface->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
        }
    }
    public function getHelper_0() {
        return $this->anyType;
    }
    public function doEndTag_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3('Tag Ended', $this, 'doEndTag');
        }
        $this->anyType = null;
        return parent::doEndTag_0();
    }
}

\tags\HelperTag::jclinit();

