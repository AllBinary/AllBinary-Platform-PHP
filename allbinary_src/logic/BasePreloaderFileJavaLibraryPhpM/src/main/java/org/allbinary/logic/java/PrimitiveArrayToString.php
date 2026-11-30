<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java;

class PrimitiveArrayToString extends \java\lang\Object_ {
    public static $jci_PrimitiveArrayToString = false;

    public static function jclinit() {
        if (self::$jci_PrimitiveArrayToString) {
            return;
        }
        self::$jci_PrimitiveArrayToString = true;
    }

    public function initFields_PrimitiveArrayToString() {
        return $this;
    }

    public function jinit_PrimitiveArrayToString_0() {
        $this->jinit_Object_0();
        $this->initFields_PrimitiveArrayToString();
        return $this;
    }
    public static function toString_1($floats) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = 0;
        for (; ($index < \count($floats)); $index = \JR::i32($index + 1)) {
            $stringBuffer->appendfloat_1($floats[$index]);
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\java\PrimitiveArrayToString::jclinit();

