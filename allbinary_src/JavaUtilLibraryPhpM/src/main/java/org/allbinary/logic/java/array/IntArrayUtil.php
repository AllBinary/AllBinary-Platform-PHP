<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\array;

class IntArrayUtil extends \java\lang\Object_ {
    public static $jci_IntArrayUtil = false;

    public static function jclinit() {
        if (self::$jci_IntArrayUtil) {
            return;
        }
        self::$jci_IntArrayUtil = true;
    }

    public function initFields_IntArrayUtil() {
        return $this;
    }
    public function jinit_IntArrayUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_IntArrayUtil();
        return $this;
    }
    public static function toString_1_intA($array) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = 0;
        for (; ($index < \count($array)); $index = \JR::i32($index + 1)) {
            $stringBuffer->appendint_1($array[$index]);
            if (($index < \count($array))) {
                $stringBuffer->append_1(', ');
            }
        }
        return $stringBuffer->toString_0();
    }
    public static function toString_1_intAA($array) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = 0;
        for (; ($index < \count($array)); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1('{');
            $index2 = 0;
            for (; ($index2 < \count($array[$index])); $index2 = \JR::i32($index2 + 1)) {
                $stringBuffer->appendint_1(\JR::d2i($array[$index][$index2]));
                if (($index2 < \JR::i32(\count($array[$index]) - 1))) {
                    $stringBuffer->append_1(', ');
                }
            }
            $stringBuffer->append_1('}');
            if (($index < \JR::i32(\count($array) - 1))) {
                $stringBuffer->append_1(", \n");
            }
        }
        return $stringBuffer->toString_0();
    }
    public static function toString_1_intAAA($array) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $index = 0;
        for (; ($index < \count($array)); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1('{');
            $index2 = 0;
            for (; ($index2 < \count($array[$index])); $index2 = \JR::i32($index2 + 1)) {
                $stringBuffer->append_1('{');
                $index3 = 0;
                for (; ($index3 < \count($array[$index][$index2])); $index3 = \JR::i32($index3 + 1)) {
                    $stringBuffer->appendint_1(\JR::d2i($array[$index][$index2][$index3]));
                    if (($index3 < \JR::i32(\count($array[$index][$index2]) - 1))) {
                        $stringBuffer->append_1(', ');
                    }
                }
                $stringBuffer->append_1('}');
                if (($index2 < \JR::i32(\count($array[$index]) - 1))) {
                    $stringBuffer->append_1(', ');
                }
            }
            $stringBuffer->append_1('}');
            if (($index < \JR::i32(\count($array) - 1))) {
                $stringBuffer->append_1(", \n");
            }
        }
        return $stringBuffer->toString_0();
    }
    public static function toString_1($a1) {
        if (\JR::isArr($a1)) {
            return self::toString_1_intA($a1);
        }
        if (\JR::isArr($a1)) {
            return self::toString_1_intAA($a1);
        }
        if (\JR::isArr($a1)) {
            return self::toString_1_intAAA($a1);
        }
        return self::toString_1_intA($a1);
    }
}

\org\allbinary\logic\java\array\IntArrayUtil::jclinit();

