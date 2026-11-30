<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class InputFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $KEY_CODE_LABEL = null;
    public $DEVICE_ID_LABEL = null;
    public $MAX = 0;
    public $inputIntegerArray = null;
    public $NO_INPUT = null;
    public static $jci_InputFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InputFactory) {
            return;
        }
        self::$jci_InputFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_InputFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->KEY_CODE_LABEL = 'KeyCode: ';
        $this->DEVICE_ID_LABEL = 'DeviceId: ';
        $this->MAX = \org\allbinary\logic\math\SmallIntegerSingletonFactory::getInstance_0()->getMin_0();
        $this->inputIntegerArray = \JR::newArray($this->MAX, null);
        $this->NO_INPUT = (new \org\allbinary\game\input\Input())->jinit_Input_2(0, $this->commonStrings->UNKNOWN);
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\input\InputFactory())->jinit_InputFactory_0();
        }
        return self::$instance;
    }
    public function jinit_InputFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_InputFactory();
        $size = \count($this->inputIntegerArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $this->inputIntegerArray[$index] = $this->NO_INPUT;
        }
        return $this;
    }
    public function add_2($id, $input) {
        $this->inputIntegerArray[$id] = $input;
    }
    public function getInstanceById_1($id) {
        if (($id < 0)) {
            $id = \JR::i32(-$id);
        }
        if (($id > \count($this->inputIntegerArray))) {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Warning id: ')->appendint_1($id)->toString_0(), $this, $this->commonStrings->GET_INSTANCE);
            return $this->NO_INPUT;
        }
        return $this->inputIntegerArray[$id];
    }
}

\org\allbinary\game\input\InputFactory::jclinit();

