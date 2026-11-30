<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input;

class Input extends \java\lang\Object_ {
    public $id = 0;
    public $name = null;
    public static $jci_Input = false;

    public static function jclinit() {
        if (self::$jci_Input) {
            return;
        }
        self::$jci_Input = true;
    }

    public function initFields_Input() {
        $this->name = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_Input_2($id, $name) {
        $this->jinit_Object_0();
        $this->initFields_Input();
        $this->setId_1($id);
        $this->setName_1($name);
        return $this;
    }
    public function getId_0() {
        return $this->id;
    }
    public function setId_1($key) {
        $this->id = $key;
    }
    public function getName_0() {
        return $this->name;
    }
    public function setName_1($keyName) {
        $this->name = $keyName;
    }
    public function toString_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1('Name: ');
        $stringBuffer->append_1($this->getName_0());
        $stringBuffer->append_1(' Id: ');
        $stringBuffer->appendint_1($this->getId_0());
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\input\Input::jclinit();

