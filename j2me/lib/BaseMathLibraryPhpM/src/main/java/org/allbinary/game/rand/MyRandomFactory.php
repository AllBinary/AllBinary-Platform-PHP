<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\rand;

class MyRandomFactory extends \java\lang\Object_ {
    public $mathUtil = null;
    public $rand = null;
    public static $jci_MyRandomFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MyRandomFactory) {
            return;
        }
        self::$jci_MyRandomFactory = true;
        self::$instance = (new \org\allbinary\game\rand\MyRandomFactory())->jinit_MyRandomFactory_0();
    }

    public function initFields_MyRandomFactory() {
        $this->mathUtil = \org\allbinary\logic\math\MathUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_MyRandomFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MyRandomFactory();
        $this->rand = (new \java\util\Random())->jinit_Random_1(\java\lang\System::currentTimeMillis_0());
        return $this;
    }
    public function setSeed_1($seed) {
        $this->rand = (new \java\util\Random())->jinit_Random_1($seed);
    }
    public function getNextInt_1($range) {
        $div = \JR::i32((\JR::idiv(\java\lang\Integer::$MAX_VALUE, $range)) + 1);
        return (\JR::idiv($this->rand->nextInt_0(), $div));
    }
    public function getAbsoluteNextInt_1($range) {
        return $this->mathUtil->abs_1($this->getNextInt_1($range));
    }
    public function getAbsoluteNextIntAllowZero_1($range) {
        if (($range == 0)) {
            return 0;
        } else {
            return $this->mathUtil->abs_1($this->getNextInt_1($range));
        }
    }
    public function shuffle_1($intArray) {
        $this->shuffleTotal_2($intArray, \JR::i32(\count($intArray) * 7));
    }
    public function shuffleTotal_2($intArray, $shuffleTotal) {
        $size = \count($intArray);
        $randomIndex = 0;
        $randomIndex2 = 0;
        $value = 0;
        $index = 0;
        for (; ($index < $shuffleTotal); $index = \JR::i32($index + 1)) {
            $randomIndex = $this->getAbsoluteNextIntAllowZero_1($size);
            $randomIndex2 = $this->getAbsoluteNextIntAllowZero_1($size);
            $value = $intArray[$randomIndex];
            $intArray[$randomIndex] = $intArray[$randomIndex2];
            $intArray[$randomIndex2] = $value;
        }
    }
    public function shuffle2_2($intArray, $intArray2) {
        $this->shuffle2Total_3($intArray, $intArray2, \JR::i32(\count($intArray) * 7));
    }
    public function shuffle2Total_3($intArray, $intArray2, $shuffleTotal) {
        $size = \count($intArray);
        $randomIndex = 0;
        $randomIndex2 = 0;
        $value = 0;
        $value2 = 0;
        $index = 0;
        for (; ($index < $shuffleTotal); $index = \JR::i32($index + 1)) {
            $randomIndex = $this->getAbsoluteNextIntAllowZero_1($size);
            $randomIndex2 = $this->getAbsoluteNextIntAllowZero_1($size);
            $value = $intArray[$randomIndex];
            $value2 = $intArray2[$randomIndex];
            $intArray[$randomIndex] = $intArray[$randomIndex2];
            $intArray[$randomIndex2] = $value;
            $intArray2[$randomIndex] = $intArray2[$randomIndex2];
            $intArray2[$randomIndex2] = $value2;
        }
    }
    public static function main_1($args) {
        $randomFactory = \org\allbinary\game\rand\MyRandomFactory::getInstance_0();
        $stringBuilder = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $size2 = 100;
        $index = 0;
        for (; ($index < $size2); $index = \JR::i32($index + 1)) {
            $stringBuilder->appendint_1($randomFactory->getAbsoluteNextInt_1(3))->append_1($commonSeps->COMMA);
        }
        \java\lang\System::$out->println_1($stringBuilder->toString_0());
        $stringBuilder->delete_2(0, $stringBuilder->length_0());
        $intArray = \JR::newArray(52, 0);
        $intArray2 = \JR::newArray(52, 0);
        $size = \count($intArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $intArray[$index] = $index;
            $intArray2[$index] = $index;
        }
        $randomFactory->shuffle2_2($intArray, $intArray2);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $stringBuilder->appendint_1($intArray[$index])->append_1($commonSeps->COMMA);
        }
        \java\lang\System::$out->println_1($stringBuilder->toString_0());
        $stringBuilder->delete_2(0, $stringBuilder->length_0());
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $stringBuilder->appendint_1($intArray2[$index])->append_1($commonSeps->COMMA);
        }
        \java\lang\System::$out->println_1($stringBuilder->toString_0());
        $found = false;
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $found = false;
            $index2 = 0;
            for (; ($index2 < $size); $index2 = \JR::i32($index2 + 1)) {
                if (($intArray[$index2] == $index)) {
                    $found = true;
                }
            }
            if ((!$found)) {
                throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_0());
            }
        }
    }
}

\org\allbinary\game\rand\MyRandomFactory::jclinit();

