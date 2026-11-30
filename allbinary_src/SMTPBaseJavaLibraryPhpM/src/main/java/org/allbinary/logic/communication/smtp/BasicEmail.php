<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp;

class BasicEmail extends \java\lang\Object_ implements \org\allbinary\logic\communication\smtp\EmailInterface {
    public $email = null;
    public static $jci_BasicEmail = false;

    public static function jclinit() {
        if (self::$jci_BasicEmail) {
            return;
        }
        self::$jci_BasicEmail = true;
    }

    public function initFields_BasicEmail() {
        return $this;
    }
    public function jinit_BasicEmail_2($emailInfo, $to) {
        $this->jinit_Object_0();
        $this->initFields_BasicEmail();
        $basicEmailInfo = $emailInfo->getBasicEmailInfo_0();
        $this->email = (new \org\allbinary\logic\communication\smtp\AbEmail())->jinit_AbEmail_7($basicEmailInfo->getEmailServerConfigurationInterface_0()->getSmtpServer_0(), $basicEmailInfo->getEmailServerConfigurationInterface_0()->getAccountName_0(), $to, $basicEmailInfo->getSubject_0(), $basicEmailInfo->getTextBody_0(), $emailInfo->getHtmlAttachment_0(), $emailInfo->getContentBase_0());
        return $this;
    }
    public function getEmail_0() {
        return $this->email->getEmail_0();
    }
    public function getMimeMessage_0() {
        return $this->email->getMimeMessage_0();
    }
    public function getDebugInfo_0() {
        return $this->email->getDebugInfo_0();
    }
    public function log_0() {
        return $this->email->log_0();
    }
    public function toHashMap_0() {
        return $this->email->toHashMap_0();
    }
    public function toXmlNode_1($document) {
        return $this->email->toXmlNode_1($document);
    }
    public function toXmlDoc_0() {
        return $this->email->toXmlDoc_0();
    }
}

\org\allbinary\logic\communication\smtp\BasicEmail::jclinit();

