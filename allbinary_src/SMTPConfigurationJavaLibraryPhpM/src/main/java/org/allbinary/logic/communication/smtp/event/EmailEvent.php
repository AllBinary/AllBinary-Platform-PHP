<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\smtp\event;

class EmailEvent extends \java\util\EventObject {
    public $emailInfo = null;
    public $userEmailEventNameData = null;
    public $attempts = 0;
    public static $jci_EmailEvent = false;

    public static function jclinit() {
        if (self::$jci_EmailEvent) {
            return;
        }
        self::$jci_EmailEvent = true;
    }

    public function initFields_EmailEvent() {
        return $this;
    }
    public function jinit_EmailEvent_4($emailEventHandler, $userEmailEventNameData, $emailInfo, $attempts) {
        $this->jinit_EventObject_1($emailEventHandler);
        $this->initFields_EmailEvent();
        $this->userEmailEventNameData = $userEmailEventNameData;
        $this->emailInfo = $emailInfo;
        return $this;
    }
    public function getEmailInfo_0() {
        return $this->emailInfo;
    }
    public function getAttempts_0() {
        return $this->attempts;
    }
    public function setAttempts_1($attempts) {
        $this->attempts = $attempts;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1("EmailEvent Log: \n");
        $stringBuffer->append_1('Event Name: ');
        $stringBuffer->append_1($this->userEmailEventNameData->toString_0());
        $stringBuffer->append_1($this->getEmailInfo_0()->toString_0());
        $stringBuffer->append_1("\nNumber of Attempts: ");
        $stringBuffer->appendint_1($this->getAttempts_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\communication\smtp\event\EmailEvent::jclinit();

