<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\input\motion;

class AllAnalogControllerVisitor extends \org\allbinary\android\input\motion\AnalogControllerVisitor {
    public static $jci_AllAnalogControllerVisitor = false;

    public static function jclinit() {
        if (self::$jci_AllAnalogControllerVisitor) {
            return;
        }
        self::$jci_AllAnalogControllerVisitor = true;
    }

    public function initFields_AllAnalogControllerVisitor() {
        return $this;
    }

    public function jinit_AllAnalogControllerVisitor_0() {
        $this->jinit_AnalogControllerVisitor_0();
        $this->initFields_AllAnalogControllerVisitor();
        return $this;
    }
    public function process_2($allbinaryLayerManager, $analogLocationInputProcessor) {
        $analogLocationInputList = \org\allbinary\game\input\analog\AnalogLocationInputFactory::getInstance_0()->getList_0();
        $analogLocationInput = null;
        $index = \JR::i32($analogLocationInputList->size_0() - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $analogLocationInput = $analogLocationInputList->get_1($index);
            $analogLocationInputProcessor->process_2($allbinaryLayerManager, $analogLocationInput);
        }
    }
}

\org\allbinary\android\input\motion\AllAnalogControllerVisitor::jclinit();

