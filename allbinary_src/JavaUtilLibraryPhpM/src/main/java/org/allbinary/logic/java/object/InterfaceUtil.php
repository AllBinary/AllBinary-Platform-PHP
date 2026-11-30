<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\anyType;

class InterfaceUtil extends \java\lang\Object_ {
    public static $jci_InterfaceUtil = false;

    public static function jclinit() {
        if (self::$jci_InterfaceUtil) {
            return;
        }
        self::$jci_InterfaceUtil = true;
    }

    public function initFields_InterfaceUtil() {
        return $this;
    }
    public function jinit_InterfaceUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_InterfaceUtil();
        return $this;
    }
    public static function viewAll_2($myClass, $lineBreak) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $interfaces = $myClass->getInterfaces_0();
        $stringBuffer->append_1($lineBreak);
        $stringBuffer->append_1('Interfaces: ');
        $stringBuffer->append_1($lineBreak);
        $index = 0;
        for (; ($index < \count($interfaces)); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1('Interface: ');
            $stringBuffer->append_1($interfaces[$index]->getName_0());
            $stringBuffer->append_1($lineBreak);
        }
        return $stringBuffer->toString_0();
    }
    public static function getClass_2($interfaceName, $interfaces) {
        if (((($interfaceName !== null) && ($interfaces !== null)) && (\count($interfaces) > 0))) {
            $index = 0;
            for (; ($index < \count($interfaces)); $index = \JR::i32($index + 1)) {
                if ((\JS::indexOf_1($interfaces[$index]->getName_0(), $interfaceName) >= 0)) {
                    return $interfaces[$index];
                }
            }
        }
        return null;
    }
    public static function isImplemented_2_Class_Any($clazz, $anyType) {
        $classes = \JR::getClass($anyType)->getInterfaces_0();
        $index = 0;
        for (; ($index < \count($classes)); $index = \JR::i32($index + 1)) {
            if ((\JS::compareTo_1($clazz->getName_0(), $classes[$index]->getName_0()) == 0)) {
                return true;
            }
        }
        return false;
    }
    public static function isImplemented_2_String_Any($className, $anyType) {
        $classes = \JR::getClass($anyType)->getInterfaces_0();
        $index = 0;
        for (; ($index < \count($classes)); $index = \JR::i32($index + 1)) {
            if ((\JS::indexOf_1($classes[$index]->getName_0(), $className) == 0)) {
                return true;
            }
        }
        return false;
    }
    public static function isImplementedView_2($clazz, $anyType) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $classes = \JR::getClass($anyType)->getInterfaces_0();
        $stringBuffer->append_1("isImplementedView: \n");
        $index = 0;
        for (; ($index < \count($classes)); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1($clazz->getName_0());
            $stringBuffer->append_1(' should be = ');
            $stringBuffer->append_1($classes[$index]->getName_0());
            $stringBuffer->append_1($classes[$index]->getName_0());
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE);
        }
        return $stringBuffer->toString_0();
    }
    public static function isImplemented_2($a1, $a2) {
        if (\JR::isStr($a1)) {
            return self::isImplemented_2_String_Any($a1, $a2);
        }
        if (\JR::isA($a1, 'Class')) {
            return self::isImplemented_2_Class_Any($a1, $a2);
        }
        return self::isImplemented_2_String_Any($a1, $a2);
    }
}

\org\allbinary\logic\java\anyType\InterfaceUtil::jclinit();

