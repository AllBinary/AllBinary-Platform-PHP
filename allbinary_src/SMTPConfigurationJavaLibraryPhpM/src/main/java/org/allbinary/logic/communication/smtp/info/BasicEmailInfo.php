<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\info;

class BasicEmailInfo extends \java\lang\Object_ {
    public $logUtil = null;
    public $subject = null;
    public $textBody = null;
    public $emailServerConfigurationInterface = null;
    public static $jci_BasicEmailInfo = false;

    public static function jclinit() {
        if (self::$jci_BasicEmailInfo) {
            return;
        }
        self::$jci_BasicEmailInfo = true;
    }

    public function initFields_BasicEmailInfo() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicEmailInfo_2($subject, $textBody) {
        $this->jinit_Object_0();
        $this->initFields_BasicEmailInfo();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->EMAILLOGGING)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->START, $this, $commonStrings->CONSTRUCTOR);
        }
        $this->subject = $subject;
        $this->textBody = $textBody;
        return $this;
    }
    public function getSubject_0() {
        return $this->subject;
    }
    public function getTextBody_0() {
        return $this->textBody;
    }
    public function getEmailServerConfigurationInterface_0() {
        return $this->emailServerConfigurationInterface;
    }
    public function setEmailServerConfigurationInterface_1($emailServerConfigurationInterface) {
        $this->emailServerConfigurationInterface = $emailServerConfigurationInterface;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->getEmailServerConfigurationInterface_0()->toString_0());
        $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        $stringBuffer->append_1("Subject: \n");
        $stringBuffer->append_1($this->getSubject_0());
        $stringBuffer->append_1("\nText Body: \n");
        $stringBuffer->append_1($this->getTextBody_0());
        return $stringBuffer->toString_0();
    }
    public function init_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
    }
}

\org\allbinary\logic\communication\smtp\info\BasicEmailInfo::jclinit();

