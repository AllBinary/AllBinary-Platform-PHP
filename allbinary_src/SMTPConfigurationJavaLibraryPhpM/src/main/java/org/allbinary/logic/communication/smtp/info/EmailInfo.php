<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\info;

class EmailInfo extends \java\lang\Object_ {
    public $logUtil = null;
    public $basicEmailInfo = null;
    public $htmlAttachment = null;
    public $contentBase = null;
    public static $jci_EmailInfo = false;

    public static function jclinit() {
        if (self::$jci_EmailInfo) {
            return;
        }
        self::$jci_EmailInfo = true;
    }

    public function initFields_EmailInfo() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_EmailInfo_1($basicEmailInfo) {
        $this->jinit_Object_0();
        $this->initFields_EmailInfo();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, $commonStrings->CONSTRUCTOR);
        }
        $this->init_3($basicEmailInfo, null, null);
        return $this;
    }
    public function jinit_EmailInfo_3($basicEmailInfo, $htmlAttachment, $contentBase) {
        $this->jinit_Object_0();
        $this->initFields_EmailInfo();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, $commonStrings->CONSTRUCTOR);
        }
        $this->init_3($basicEmailInfo, null, null);
        return $this;
    }
    public function init_3($basicEmailInfo, $htmlAttachment, $contentBase) {
        $this->basicEmailInfo = $basicEmailInfo;
        $this->htmlAttachment = $htmlAttachment;
        $this->contentBase = $contentBase;
    }
    public function getBasicEmailInfo_0() {
        return $this->basicEmailInfo;
    }
    public function getHtmlAttachment_0() {
        return $this->htmlAttachment;
    }
    public function getContentBase_0() {
        return $this->contentBase;
    }
    public function toString_0() {
        return ("Email Info: \n " . \JR::s($this->getBasicEmailInfo_0()->toString_0()));
    }
}

\org\allbinary\logic\communication\smtp\info\EmailInfo::jclinit();

