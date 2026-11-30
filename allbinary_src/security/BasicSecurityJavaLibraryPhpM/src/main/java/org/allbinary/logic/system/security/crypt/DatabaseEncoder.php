<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\system\security\crypt;

class DatabaseEncoder extends \java\lang\Object_ {
    public static $jci_DatabaseEncoder = false;

    public static function jclinit() {
        if (self::$jci_DatabaseEncoder) {
            return;
        }
        self::$jci_DatabaseEncoder = true;
    }

    public function initFields_DatabaseEncoder() {
        return $this;
    }
    public function jinit_DatabaseEncoder_0() {
        $this->jinit_Object_0();
        $this->initFields_DatabaseEncoder();
        return $this;
    }
    public static function encode_1($value) {
        try {
            $array = $value;
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $index = 0;
            for (; ($index < \count($array)); $index = \JR::i32($index + 1)) {
                $stringBuffer->append_1(\JN::toString_0(\JR::box('Byte', $array[$index])));
                if (($index < \JR::i32(\count($array) - 1))) {
                    $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
                }
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN67854) {
            $jcN67854 = \JR::caught($jxN67854);
            if (($jcN67854 instanceof \java\lang\Exception)) {
                $e = $jcN67854;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($commonStrings->EXCEPTION, 'DatabaseEncoder', 'decode', $e);
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            } else {
                throw $jxN67854;
            }
        }
    }
    public static function decode_1($value) {
        try {
            $tokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
            $vector = $tokenizer->getTokensFromString_2($value, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
            $size = $vector->size_0();
            $decode = \JR::newArray($size, 0);
            $byteOfData = null;
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $byteOfData = $vector->objectArray[$index];
                $decode[$index] = \java\lang\Byte::parseByte_1($byteOfData);
            }
            return $decode;
        } catch (\Throwable $jxN68439) {
            $jcN68439 = \JR::caught($jxN68439);
            if (($jcN68439 instanceof \java\lang\Exception)) {
                $e = $jcN68439;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            \org\allbinary\logic\communication\log\PreLogUtil::putSE_4($commonStrings->EXCEPTION, 'DatabaseEncoder', 'decode', $e);
            return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_BYTE_ARRAY;
            } else {
                throw $jxN68439;
            }
        }
    }
}

\org\allbinary\logic\system\security\crypt\DatabaseEncoder::jclinit();

