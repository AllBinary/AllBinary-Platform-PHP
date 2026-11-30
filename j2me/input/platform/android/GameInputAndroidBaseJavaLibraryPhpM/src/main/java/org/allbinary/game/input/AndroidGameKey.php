<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class AndroidGameKey extends \org\allbinary\game\input\Input {
    public static $jci_AndroidGameKey = false;

    public static function jclinit() {
        if (self::$jci_AndroidGameKey) {
            return;
        }
        self::$jci_AndroidGameKey = true;
    }

    public function initFields_AndroidGameKey() {
        return $this;
    }
    public function jinit_AndroidGameKey_2($keyCode, $name) {
        $this->jinit_Input_2($keyCode, $name);
        $this->initFields_AndroidGameKey();
        $inputFactory = \org\allbinary\game\input\InputFactory::getInstance_0();
        $inputFactory->inputIntegerArray[$this->getId_0()] = $this;
        return $this;
    }
    public function toString_0() {
        return ('AndroidGameKey: ' . \JR::s(parent::toString_0()));
    }
    public static function getString_1($keyCode) {
        $input = \org\allbinary\game\input\InputFactory::getInstance_0()->getInstanceById_1($keyCode);
        if (($input !== null)) {
            return $input->getName_0();
        } else {
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        }
    }
}

\org\allbinary\game\input\AndroidGameKey::jclinit();

