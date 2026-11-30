<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class BaseTouchInput extends \java\lang\Object_ {
    public $commonStrings = null;
    public $basicArrayListUtil = null;
    public static $jci_BaseTouchInput = false;

    public static function jclinit() {
        if (self::$jci_BaseTouchInput) {
            return;
        }
        self::$jci_BaseTouchInput = true;
    }

    public function initFields_BaseTouchInput() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->basicArrayListUtil = \org\allbinary\util\BasicArrayListUtil::getInstance_0();
        return $this;
    }
    public function jinit_BaseTouchInput_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseTouchInput();
        return $this;
    }
    public function getList_0() {
        return $this->basicArrayListUtil->getImmutableInstance_0();
    }
    public function toString_0() {
        return \JR::getClass($this)->getName_0();
    }
}

\org\allbinary\input\motion\button\BaseTouchInput::jclinit();

