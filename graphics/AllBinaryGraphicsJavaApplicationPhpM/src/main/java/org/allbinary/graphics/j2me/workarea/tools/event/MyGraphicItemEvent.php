<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me\workarea\tools\event;

class MyGraphicItemEvent extends \java\util\EventObject {
    public static $jci_MyGraphicItemEvent = false;

    public static function jclinit() {
        if (self::$jci_MyGraphicItemEvent) {
            return;
        }
        self::$jci_MyGraphicItemEvent = true;
    }

    public function initFields_MyGraphicItemEvent() {
        return $this;
    }
    public function jinit_MyGraphicItemEvent_1($source) {
        $this->jinit_EventObject_1($source);
        $this->initFields_MyGraphicItemEvent();
        return $this;
    }
    public function getSource_0() {
        return parent::getSource_0();
    }
    public function toString_0() {
        return parent::toString_0();
    }
    public function getCommand_0() {
        $myEventSource = $this->getSource_0();
        return $myEventSource->getCommand_0();
    }
    public function getTreeNode_0() {
        $myEventSource = $this->getSource_0();
        return $myEventSource->getTreeNode_0();
    }
    public function getAngle_0() {
        $myEventSource = $this->getSource_0();
        return $myEventSource->getAngle_0();
    }
}

\org\allbinary\graphics\j2me\workarea\tools\event\MyGraphicItemEvent::jclinit();

