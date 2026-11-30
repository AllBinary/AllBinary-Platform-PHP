<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\string\tokens;

class UniqueTokens extends \java\lang\Object_ {
    public $specialCharacters = null;
    public static $jci_UniqueTokens = false;

    public static function jclinit() {
        if (self::$jci_UniqueTokens) {
            return;
        }
        self::$jci_UniqueTokens = true;
    }

    public function initFields_UniqueTokens() {
        $this->specialCharacters = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function jinit_UniqueTokens_0() {
        $this->jinit_Object_0();
        $this->initFields_UniqueTokens();
        $this->specialCharacters->add_1('!');
        $this->specialCharacters->add_1('@');
        $this->specialCharacters->add_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->POUND);
        $this->specialCharacters->add_1('$');
        $this->specialCharacters->add_1('%');
        $this->specialCharacters->add_1('^');
        $this->specialCharacters->add_1(\org\allbinary\string\CommonSeps::getInstance_0()->AMPERSAND);
        $this->specialCharacters->add_1(\org\allbinary\string\CommonPhoneStrings::getInstance_0()->STAR);
        $this->specialCharacters->add_1('(');
        $this->specialCharacters->add_1(')');
        $this->specialCharacters->add_1('-');
        $this->specialCharacters->add_1('_');
        $this->specialCharacters->add_1('+');
        $this->specialCharacters->add_1('=');
        $this->specialCharacters->add_1("\\");
        $this->specialCharacters->add_1('|');
        $this->specialCharacters->add_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
        $this->specialCharacters->add_1(',');
        $this->specialCharacters->add_1('<');
        $this->specialCharacters->add_1('>');
        $this->specialCharacters->add_1('?');
        $this->specialCharacters->add_1('/');
        $this->specialCharacters->add_1('~');
        $this->specialCharacters->add_1('`');
        return $this;
    }
    public function getWhithoutDashesAndSkipNumberOnlyTokens_1($stringVector) {
        try {
            $hashSet = (new \java\util\HashSet())->jinit_HashSet_0();
            $index = 0;
            $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
            while (($index < $stringVector->size_0())) {
                $keywords = $stringVector->get_1($index);
                $tokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1($commonSeps->COMMA);
                $keywordVector = $tokenizer->getTokensFromString_2($keywords, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
                $forIndex = 0;
                for (; ($forIndex < $keywordVector->size_0()); $forIndex = \JR::i32($forIndex + 1)) {
                    $cleanString = $keywordVector->get_1($forIndex);
                    $cleanString = \JS::trim_0($cleanString);
                    if ((\JS::indexOf_1($cleanString, 45) != -1)) {
                        $cleanString = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_2('-', $commonSeps->SPACE)->all_1($cleanString);
                    }
                    $hashSet->add_1($cleanString);
                    if ((\JS::indexOf_1($cleanString, 32) != -1)) {
                        $spaceTokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1($commonSeps->SPACE);
                        $subKeywordVector = $spaceTokenizer->getTokensFromString_2($cleanString, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
                        $spaceIndex = 0;
                        for (; ($spaceIndex < $subKeywordVector->size_0()); $spaceIndex = \JR::i32($spaceIndex + 1)) {
                            $subCleanString = $subKeywordVector->get_1($spaceIndex);
                            if (((!$this->isSpecialCharacter_1($subCleanString)) && (!$this->numberOnly_1($subCleanString)))) {
                                $hashSet->add_1($subCleanString);
                            }
                        }
                    }
                }
                $index = \JR::i32($index + 1);
            }
            return $hashSet;
        } catch (\Throwable $jxN68502) {
            $jcN68502 = \JR::caught($jxN68502);
            if (($jcN68502 instanceof \java\lang\Exception)) {
                $e = $jcN68502;
            throw \JR::t($e);
            } else {
                throw $jxN68502;
            }
        }
    }
    public function numberOnly_1($subCleaningString) {
        try {
            \java\lang\Integer::parseInt_1($subCleaningString);
            return true;
        } catch (\Throwable $jxN69725) {
            $jcN69725 = \JR::caught($jxN69725);
            if (($jcN69725 instanceof \java\lang\NumberFormatException)) {
                $e = $jcN69725;
            return false;
            } else {
                throw $jxN69725;
            }
        }
    }
    public function isSpecialCharacter_1($subCleaningString) {
        $index = 0;
        for (; ($index < $this->specialCharacters->size_0()); $index = \JR::i32($index + 1)) {
            if ((\JS::compareTo_1($subCleaningString, $this->specialCharacters->get_1($index)) == 0)) {
                return true;
            }
        }
        return false;
    }
}

\org\allbinary\logic\string\tokens\UniqueTokens::jclinit();

