<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\osgi;

class InputAutomationModuleOSGIServiceVisitor extends \java\lang\Object_ implements \org\allbinary\osgi\OSGIServiceVisitorInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_InputAutomationModuleOSGIServiceVisitor = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationModuleOSGIServiceVisitor) {
            return;
        }
        self::$jci_InputAutomationModuleOSGIServiceVisitor = true;
    }

    public function initFields_InputAutomationModuleOSGIServiceVisitor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_InputAutomationModuleOSGIServiceVisitor_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationModuleOSGIServiceVisitor();
        return $this;
    }
    public function visit_1_Any($anyType) {
        return $this->visit_1($anyType);
    }
    public function visit_1_OSGIServiceInterface($osgiServiceInterface) {
        try {
            $inputAutomationModuleService = $osgiServiceInterface;
            $inputAutomationModuleInterfaceArray = $inputAutomationModuleService->getInputAutomationModuleInterfaceArray_0();
            $index = 0;
            for (; ($index < \count($inputAutomationModuleInterfaceArray)); $index = \JR::i32($index + 1)) {
                \org\allbinary\input\automation\InputAutomationJFrame::getInstance_0()->onAdd_1(\org\allbinary\input\automation\configuration\InputAutomationConfigurationUtil::getChangeEvent_1($inputAutomationModuleInterfaceArray[$index]));
            }
            return true;
        } catch (\Throwable $jxN68714) {
            $jcN68714 = \JR::caught($jxN68714);
            if (($jcN68714 instanceof \java\lang\Exception)) {
                $e = $jcN68714;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'visit', $e);
            return false;
            } else {
                throw $jxN68714;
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

\org\allbinary\input\automation\module\osgi\InputAutomationModuleOSGIServiceVisitor::jclinit();

