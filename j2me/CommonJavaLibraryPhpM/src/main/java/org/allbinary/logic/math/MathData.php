<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math;

class MathData extends \java\lang\Object_ {
    public $EQUALS = null;
    public $PLUS = null;
    public $GREATER_THAN = null;
    public $MINUS = null;
    public $DIVIDE = null;
    public $MULTIPLY = null;
    public static $jci_MathData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MathData) {
            return;
        }
        self::$jci_MathData = true;
        self::$instance = (new \org\allbinary\logic\math\MathData())->jinit_MathData_0();
    }

    public function initFields_MathData() {
        $this->PLUS = '+';
        $this->GREATER_THAN = '>';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_MathData_0() {
        $this->jinit_Object_0();
        $this->initFields_MathData();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $this->EQUALS = $commonSeps->EQUALS;
        $this->MINUS = $commonSeps->DASH;
        $this->DIVIDE = $commonSeps->FORWARD_SLASH;
        $this->MULTIPLY = \org\allbinary\string\CommonPhoneStrings::getInstance_0()->STAR;
        return $this;
    }
}

\org\allbinary\logic\math\MathData::jclinit();

