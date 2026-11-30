<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\java\anyType;

class MethodUtil extends \java\lang\Object_ {
    public static $jci_MethodUtil = false;

    public static function jclinit() {
        if (self::$jci_MethodUtil) {
            return;
        }
        self::$jci_MethodUtil = true;
    }

    public function initFields_MethodUtil() {
        return $this;
    }
    public function jinit_MethodUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MethodUtil();
        return $this;
    }
    public static function viewAll_2($myClass, $lineBreak) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $method = $myClass->getMethods_0();
        $stringBuffer->append_1('Methods: ');
        $stringBuffer->append_1($lineBreak);
        $index = 0;
        for (; ($index < \count($method)); $index = \JR::i32($index + 1)) {
            $stringBuffer->append_1($method[$index]->getReturnType_0()->getName_0());
            $stringBuffer->append_1(' ');
            $stringBuffer->append_1($method[$index]->getName_0());
            $stringBuffer->append_1('(');
            \org\allbinary\logic\java\anyType\ParamsUtil::viewParams_1($method[$index]->getParameterTypes_0());
            $stringBuffer->append_1(')');
            $stringBuffer->append_1($lineBreak);
        }
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\logic\java\anyType\MethodUtil::jclinit();

