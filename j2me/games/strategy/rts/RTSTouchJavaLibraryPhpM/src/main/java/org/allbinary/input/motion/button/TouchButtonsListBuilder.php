<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\motion\button;

class TouchButtonsListBuilder extends \org\allbinary\input\motion\button\BaseTouchInput {
    public $baseTouchInputList = null;
    public static $jci_TouchButtonsListBuilder = false;

    public static function jclinit() {
        if (self::$jci_TouchButtonsListBuilder) {
            return;
        }
        self::$jci_TouchButtonsListBuilder = true;
    }

    public function initFields_TouchButtonsListBuilder() {
        $this->baseTouchInputList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }

    public function jinit_TouchButtonsListBuilder_0() {
        $this->jinit_BaseTouchInput_0();
        $this->initFields_TouchButtonsListBuilder();
        return $this;
    }
    public function addList_1($list) {
        $size = $this->baseTouchInputList->size_0();
        $baseTouchInput = null;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $baseTouchInput = $this->baseTouchInputList->get_1($index);
            $list->addAllList_1($baseTouchInput->getList_0());
        }
    }
    public function add_1($baseTouchInput) {
        $this->baseTouchInputList->add_1($baseTouchInput);
    }
}

\org\allbinary\input\motion\button\TouchButtonsListBuilder::jclinit();

