<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\actions\script\condition\processors\input;

class KeyCharDefaultComboBoxModelFactory extends \java\lang\Object_ {
    public static $jci_KeyCharDefaultComboBoxModelFactory = false;

    public static function jclinit() {
        if (self::$jci_KeyCharDefaultComboBoxModelFactory) {
            return;
        }
        self::$jci_KeyCharDefaultComboBoxModelFactory = true;
    }

    public function initFields_KeyCharDefaultComboBoxModelFactory() {
        return $this;
    }
    public function jinit_KeyCharDefaultComboBoxModelFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_KeyCharDefaultComboBoxModelFactory();
        return $this;
    }
    public static function getInstance_0() {
        $defaultComboBoxModel = (new \org\allbinary\input\automation\actions\script\condition\processors\input\DefaultComboBoxModel())->jinit_DefaultComboBoxModel_0();
        $keyArray = \org\allbinary\input\KeySingletonFactory::getArray_0();
        $index = 0;
        for (; ($index < \count($keyArray)); $index = \JR::i32($index + 1)) {
            $nextKey = $keyArray[$index];
            $keyStroke = \org\allbinary\input\automation\actions\script\condition\processors\input\KeyStroke::getKeyStroke_2(\JN::intValue_0($nextKey), 0);
            $keyChar = \abbot\tester\KeyStrokeMap::getChar_1($keyStroke);
            $defaultComboBoxModel->addElement_1(\java\lang\Character::toString_1($keyChar));
        }
        return $defaultComboBoxModel;
    }
}

\org\allbinary\input\automation\actions\script\condition\processors\input\KeyCharDefaultComboBoxModelFactory::jclinit();

