<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\util\visitor;

class Visitor extends \java\lang\Object_ implements \org\allbinary\logic\util\visitor\VisitorInterface {
    public $nullUtil = null;
    public static $jci_Visitor = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_Visitor) {
            return;
        }
        self::$jci_Visitor = true;
        self::$instance = (new \org\allbinary\logic\util\visitor\Visitor())->jinit_Visitor_0();
    }

    public function initFields_Visitor() {
        $this->nullUtil = \org\allbinary\logic\NullUtil::getInstance_0();
        return $this;
    }

    public function jinit_Visitor_0() {
        $this->jinit_Object_0();
        $this->initFields_Visitor();
        return $this;
    }
    public function visit_1($anyType) {
        return $this->nullUtil->NULL_OBJECT;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\logic\util\visitor\Visitor::jclinit();

