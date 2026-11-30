<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\robot\osgi;

class InputAutomationRobotOSGIServiceVisitor extends \java\lang\Object_ implements \org\allbinary\osgi\OSGIServiceVisitorInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_InputAutomationRobotOSGIServiceVisitor = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationRobotOSGIServiceVisitor) {
            return;
        }
        self::$jci_InputAutomationRobotOSGIServiceVisitor = true;
    }

    public function initFields_InputAutomationRobotOSGIServiceVisitor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationRobotOSGIServiceVisitor_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationRobotOSGIServiceVisitor();
        return $this;
    }
    public function visit_1_Any($anyType) {
        return $this->visit_1($anyType);
    }
    public function visit_1_OSGIServiceInterface($osgiServiceInterface) {
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, 'visit');
            $inputAutomationRobotServiceInterface = $osgiServiceInterface;
            $inputRobotInterfaceArray = $inputAutomationRobotServiceInterface->getInputRobotInterfaceArray_0();
            $index = 0;
            for (; ($index < \count($inputRobotInterfaceArray)); $index = \JR::i32($index + 1)) {
                $this->logUtil->putF_3(('Adding: ' . \JR::s($inputRobotInterfaceArray[$index]->getName_0())), $this, 'visit');
                \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->add_1($inputRobotInterfaceArray[$index]);
            }
            return true;
        } catch (\Throwable $jxN68789) {
            $jcN68789 = \JR::caught($jxN68789);
            if (($jcN68789 instanceof \java\lang\Exception)) {
                $e = $jcN68789;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'visit', $e);
            return false;
            } else {
                throw $jxN68789;
            }
        }
    }
    public function visit_1($a1) {
        if (\JR::isA($a1, 'OSGIServiceInterface')) {
            return $this->visit_1_OSGIServiceInterface($a1);
        }
        return $this->visit_1_Any($a1);
    }
}

\org\allbinary\input\automation\robot\osgi\InputAutomationRobotOSGIServiceVisitor::jclinit();

