<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\string;

class SpecialCharacterUtil extends \java\lang\Object_ {
    public static $jci_SpecialCharacterUtil = false;

    public static function jclinit() {
        if (self::$jci_SpecialCharacterUtil) {
            return;
        }
        self::$jci_SpecialCharacterUtil = true;
    }

    public function initFields_SpecialCharacterUtil() {
        return $this;
    }

    public function jinit_SpecialCharacterUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_SpecialCharacterUtil();
        return $this;
    }
    public static function getHashMap_0() {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2('!', $stringUtil->EMPTY_STRING);
        $hashMap->put_2('@', $stringUtil->EMPTY_STRING);
        $hashMap->put_2($commonPhoneStrings->POUND, $stringUtil->EMPTY_STRING);
        $hashMap->put_2('$', $stringUtil->EMPTY_STRING);
        $hashMap->put_2('%', $stringUtil->EMPTY_STRING);
        $hashMap->put_2('^', $stringUtil->EMPTY_STRING);
        $hashMap->put_2($commonSeps->AMPERSAND, $stringUtil->EMPTY_STRING);
        $hashMap->put_2($commonPhoneStrings->STAR, $stringUtil->EMPTY_STRING);
        $hashMap->put_2($commonSeps->PARENTHESIS_OPEN, $stringUtil->EMPTY_STRING);
        $hashMap->put_2($commonSeps->PARENTHESIS_CLOSE, $stringUtil->EMPTY_STRING);
        $hashMap->put_2($commonSeps->DASH, $stringUtil->EMPTY_STRING);
        $hashMap->put_2($commonSeps->UNDERSCORE, $stringUtil->EMPTY_STRING);
        $hashMap->put_2(\org\allbinary\logic\math\MathData::getInstance_0()->PLUS, $stringUtil->EMPTY_STRING);
        $hashMap->put_2($commonSeps->EQUALS, $stringUtil->EMPTY_STRING);
        $hashMap->put_2("\\", $stringUtil->EMPTY_STRING);
        $hashMap->put_2('|', $stringUtil->EMPTY_STRING);
        $hashMap->put_2(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP, $stringUtil->EMPTY_STRING);
        $hashMap->put_2(',', $stringUtil->EMPTY_STRING);
        $hashMap->put_2('<', $stringUtil->EMPTY_STRING);
        $hashMap->put_2('>', $stringUtil->EMPTY_STRING);
        $hashMap->put_2('?', $stringUtil->EMPTY_STRING);
        $hashMap->put_2(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR, $stringUtil->EMPTY_STRING);
        $hashMap->put_2('~', $stringUtil->EMPTY_STRING);
        $hashMap->put_2('`', $stringUtil->EMPTY_STRING);
        return $hashMap;
    }
}

\org\allbinary\logic\string\SpecialCharacterUtil::jclinit();

