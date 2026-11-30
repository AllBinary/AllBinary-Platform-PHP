<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class InputAutomationTypeDefaultComboBoxModelFactory extends \java\lang\Object_ {
    public static $jci_InputAutomationTypeDefaultComboBoxModelFactory = false;

    public static function jclinit() {
        if (self::$jci_InputAutomationTypeDefaultComboBoxModelFactory) {
            return;
        }
        self::$jci_InputAutomationTypeDefaultComboBoxModelFactory = true;
    }

    public function initFields_InputAutomationTypeDefaultComboBoxModelFactory() {
        return $this;
    }
    public function jinit_InputAutomationTypeDefaultComboBoxModelFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InputAutomationTypeDefaultComboBoxModelFactory();
        return $this;
    }
    public static function getInstance_0() {
        $defaultComboBoxModel = (new \org\allbinary\input\automation\actions\script\condition\processors\input\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_0();
        $set = \org\allbinary\input\automation\robot\InputRobotFactory::getInstance_0()->get_0()->keySet_0();
        $nameArray = $set->toArray_0();
        $size = \count($nameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $defaultComboBoxModel->addElement_1($nameArray[$index]);
        }
        return $defaultComboBoxModel;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\InputAutomationTypeDefaultComboBoxModelFactory::jclinit();

