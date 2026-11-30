<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer;

class LayerUtil extends \java\lang\Object_ {
    public static $jci_LayerUtil = false;
    public static $HASHTABLE = 'Hashtable: ';

    public static function jclinit() {
        if (self::$jci_LayerUtil) {
            return;
        }
        self::$jci_LayerUtil = true;
    }

    public function initFields_LayerUtil() {
        return $this;
    }

    public function jinit_LayerUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_LayerUtil();
        return $this;
    }
    public static function toString_4($hashtable, $x, $y, $z) {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $positionStrings = \org\allbinary\math\PositionStrings::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(self::$HASHTABLE);
        $stringBuffer->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($hashtable));
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->X_LABEL);
        $stringBuffer->appendint_1($x);
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->Y_LABEL);
        $stringBuffer->appendint_1($y);
        $stringBuffer->append_1($commonSeps->SPACE);
        $stringBuffer->append_1($positionStrings->Z_LABEL);
        $stringBuffer->appendint_1($z);
        return $stringBuffer->toString_0();
    }
}

\org\allbinary\game\layer\LayerUtil::jclinit();

