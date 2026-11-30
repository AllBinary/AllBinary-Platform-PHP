<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\event;

class AllBinaryEventObject extends \java\lang\Object_ {
    public $source = null;
    public static $jci_AllBinaryEventObject = false;
    public static $NULL_EVENT = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryEventObject) {
            return;
        }
        self::$jci_AllBinaryEventObject = true;
        self::$NULL_EVENT = (new \org\allbinary\logic\util\event\AllBinaryEventObject())->jinit_AllBinaryEventObject_1(\org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT);
    }

    public function initFields_AllBinaryEventObject() {
        return $this;
    }
    public function jinit_AllBinaryEventObject_1($anyType) {
        $this->jinit_Object_0();
        $this->initFields_AllBinaryEventObject();
        $this->source = $anyType;
        return $this;
    }
    public function getSource_0() {
        return $this->source;
    }
    public function setSource_1($source) {
        $this->source = $source;
    }
}

\org\allbinary\logic\util\event\AllBinaryEventObject::jclinit();

