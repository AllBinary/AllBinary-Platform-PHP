<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\capital\event;

class CapitalEvent extends \org\allbinary\logic\util\event\AllBinaryEventObject {
    public $value = 0;
    public static $jci_CapitalEvent = false;

    public static function jclinit() {
        if (self::$jci_CapitalEvent) {
            return;
        }
        self::$jci_CapitalEvent = true;
    }

    public function initFields_CapitalEvent() {
        return $this;
    }
    public function jinit_CapitalEvent_1($anyType) {
        $this->jinit_AllBinaryEventObject_1($anyType);
        $this->initFields_CapitalEvent();
        return $this;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1("CapitalEvent: Value: \n");
        $stringBuffer->appendint_1($this->getValue_0());
        return $stringBuffer->toString_0();
    }
    public function getValue_0() {
        return $this->value;
    }
    public function setValue_1($value) {
        $this->value = $value;
    }
}

\org\allbinary\game\layer\capital\event\CapitalEvent::jclinit();

