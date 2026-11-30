<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class PCGameKey extends \org\allbinary\game\input\Input {
    public static $jci_PCGameKey = false;

    public static function jclinit() {
        if (self::$jci_PCGameKey) {
            return;
        }
        self::$jci_PCGameKey = true;
    }

    public function initFields_PCGameKey() {
        return $this;
    }
    public function jinit_PCGameKey_2($keyCode, $name) {
        $this->jinit_Input_2($keyCode, $name);
        $this->initFields_PCGameKey();
        $id = $this->getId_0();
        if (($id >= 0)) {
            \org\allbinary\game\input\InputFactory::getInstance_0()->add_2($id, $this);
        }
        return $this;
    }
    public function toString_0() {
        return ('PCGameKey: ' . \JR::s(parent::toString_0()));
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

\org\allbinary\game\input\PCGameKey::jclinit();

