<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\form\item\validation;

class AllCommandsVisitor extends \org\allbinary\logic\util\visitor\Visitor {
    public static $jci_AllCommandsVisitor = false;

    public static function jclinit() {
        if (self::$jci_AllCommandsVisitor) {
            return;
        }
        self::$jci_AllCommandsVisitor = true;
    }

    public function initFields_AllCommandsVisitor() {
        return $this;
    }
    public function jinit_AllCommandsVisitor_0() {
        $this->jinit_Visitor_0();
        $this->initFields_AllCommandsVisitor();
        return $this;
    }
    public function visit_1($anyType) {
        return \org\allbinary\logic\java\bool\BooleanFactory::getInstance_0()->TRUE;
    }
}

\org\allbinary\graphics\form\item\validation\AllCommandsVisitor::jclinit();

