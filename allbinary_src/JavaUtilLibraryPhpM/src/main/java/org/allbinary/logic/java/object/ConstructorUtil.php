<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\anyType;

class ConstructorUtil extends \java\lang\Object_ {
    public static $jci_ConstructorUtil = false;

    public static function jclinit() {
        if (self::$jci_ConstructorUtil) {
            return;
        }
        self::$jci_ConstructorUtil = true;
    }

    public function initFields_ConstructorUtil() {
        return $this;
    }
    public function jinit_ConstructorUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ConstructorUtil();
        return $this;
    }
    public static function viewAll_2($myClass, $lineBreak) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $constructor = $myClass->getConstructors_0();
        $stringBuffer->append_1('Constructors: ');
        $stringBuffer->append_1($lineBreak);
        $index = 0;
        for (; ($index < \count($constructor)); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1(\org\allbinary\logic\java\anyType\ConstructorUtil::view_2($constructor[$index], $lineBreak));
        }
        return $stringBuffer->toString_0();
    }
    public static function view_2($constructor, $lineBreak) {
        if (($constructor !== null)) {
            $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\JA::getName_0($constructor));
            $classes = \JA::getParameterTypes_0($constructor);
            $index = 0;
            for (; ($index < \count($classes)); $index = \JR::i32($index + 1)) {
                $stringBuffer->append_1($commonSeps->SPACE);
                $stringBuffer->append_1($classes[$index]->getName_0());
                $stringBuffer->append_1($commonSeps->COLON);
                $stringBuffer->appendint_1($index);
            }
            $stringBuffer->append_1($lineBreak);
            return $stringBuffer->toString_0();
        } else {
            return 'Constructor Null';
        }
    }
}

\org\allbinary\logic\java\anyType\ConstructorUtil::jclinit();

