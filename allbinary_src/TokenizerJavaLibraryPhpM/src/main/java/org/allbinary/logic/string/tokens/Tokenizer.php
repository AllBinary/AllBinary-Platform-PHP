<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\string\tokens;

class Tokenizer extends \java\lang\Object_ {
    public $sep = null;
    public $endSep = null;
    public static $jci_Tokenizer = false;

    public static function jclinit() {
        if (self::$jci_Tokenizer) {
            return;
        }
        self::$jci_Tokenizer = true;
    }

    public function initFields_Tokenizer() {
        $this->endSep = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        return $this;
    }
    public function jinit_Tokenizer_1($sep) {
        $this->jinit_Object_0();
        $this->initFields_Tokenizer();
        if ((\org\allbinary\TsUtil::getInstance_0()->compareTo_2($sep, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING) == 0)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Sep provided is not valid'));
        }
        $this->sep = $sep;
        return $this;
    }
    public function setSep_1($sep) {
        $this->sep = $sep;
    }
    public function setEndSep_1($endSep) {
        $this->endSep = $endSep;
    }
    public function getInsideSep_1($string) {
        $tokenList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $index = 0;
        $size = \JS::length_0($string);
        while (($index < $size)) {
            $index = \JS::indexOf_2($string, $this->sep, $index);
            if (($index != -1)) {
                $end = \JS::indexOf_2($string, $this->endSep, \JR::i32($index + \JS::length_0($this->sep)));
                if (($end != -1)) {
                    $tokenList->add_1(\JS::substring_2($string, \JR::i32($index + \JS::length_0($this->sep)), \JR::i32($end - (\JR::i32(\JS::length_0($this->endSep) - 1)))));
                    $index = \JR::i32($end + \JS::length_0($this->endSep));
                } else {
                }
            } else {
                break;
            }
        }
        return $tokenList;
    }
    public function getTokensFromString_2($string, $tokenVector) {
        $index = 0;
        $end = 0;
        while (($index < \JS::length_0($string))) {
            $end = \JS::indexOf_2($string, $this->sep, $index);
            if (($end != -1)) {
                $tokenVector->add_1(\JS::substring_2($string, $index, $end));
                $index = \JR::i32($end + \JS::length_0($this->sep));
            } else {
                $tokenVector->add_1(\JS::substring_2($string, $index, \JS::length_0($string)));
                break;
            }
        }
        return $tokenVector;
    }
    public function getTokens_1($stringVector) {
        $tokenHashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        $string = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $end = 0;
        $size = $stringVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $string = $stringVector->objectArray[$index];
            $end = \JS::indexOf_1($string, $this->sep);
            if (($end >= 0)) {
                $tokenHashtable->put_2(\JS::substring_2($string, 0, $end), \JS::substring_2($string, \JR::i32($end + 1), \JS::length_0($string)));
            }
        }
        return $tokenHashtable;
    }
}

\org\allbinary\logic\string\tokens\Tokenizer::jclinit();

