<?php
// Generated Code Do Not Modify
namespace org\allbinary\data;

class CamelCaseUtil extends \java\lang\Object_ {
    public $commonSeps = null;
    public static $jci_CamelCaseUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CamelCaseUtil) {
            return;
        }
        self::$jci_CamelCaseUtil = true;
        self::$instance = (new \org\allbinary\data\CamelCaseUtil())->jinit_CamelCaseUtil_0();
    }

    public function initFields_CamelCaseUtil() {
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        return $this;
    }

    public function jinit_CamelCaseUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_CamelCaseUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getAsCamelCase_2($string, $stringBuilder) {
        $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
        $stringBuilder->delete_2(0, $stringBuilder->length_0());
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $tokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1($this->commonSeps->UNDERSCORE);
        $tokenizer->getTokensFromString_2($string, $list);
        $size = $list->size_0();
        $word = null;
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $word = $list->get_1($i);
            $word = ($stringValidationUtil->isEmpty_1($word) ? $word : (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->appendchar_1(\java\lang\Character::toUpperCase_1(\JS::charAt_1($word, 0)))->append_1(\JS::toLowerCase_0(\JS::substring_1($word, 1)))->toString_0());
            $stringBuilder->append_1($word);
        }
        return $stringBuilder->toString_0();
    }
}

\org\allbinary\data\CamelCaseUtil::jclinit();

