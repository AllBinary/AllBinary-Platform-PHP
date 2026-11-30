<?php
// Generated Code Do Not Modify
namespace org\allbinary\util;

class BasicArrayListUtil extends \java\lang\Object_ {
    public $NULL_ARRAY_OF_ARRAY = null;
    public $myRandomFactory = null;
    public $immutableInstance = null;
    public static $jci_BasicArrayListUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_BasicArrayListUtil) {
            return;
        }
        self::$jci_BasicArrayListUtil = true;
        self::$instance = (new \org\allbinary\util\BasicArrayListUtil())->jinit_BasicArrayListUtil_0();
    }

    public function initFields_BasicArrayListUtil() {
        $this->NULL_ARRAY_OF_ARRAY = \JR::newArray2(0, 0, null);
        $this->myRandomFactory = \org\allbinary\game\rand\MyRandomFactory::getInstance_0();
        $this->immutableInstance = (new \org\allbinary\util\ImmutableBasicArrayList())->jinit_ImmutableBasicArrayList_2('Immutable', 0);
        return $this;
    }

    public function jinit_BasicArrayListUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicArrayListUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getRandom_1($list) {
        $i_random = $this->getRandomIndex_1($list);
        return $list->objectArray[$i_random];
    }
    public function getRandomIndex_1($list) {
        return $this->myRandomFactory->getAbsoluteNextInt_1($list->size_0());
    }
    public function reverse_1($list) {
        $lastMinusOneIndex = \JR::i32($list->size_0() - 2);
        $temp = null;
        $size = \JR::idiv($lastMinusOneIndex, 2);
        $secondSwapIndex = 0;
        $index = 0;
        for (; ($index <= $size); $index = \JR::i32($index + 1)) {
            $secondSwapIndex = \JR::i32($lastMinusOneIndex - $index);
            $temp = $list->removeAt_1($index);
            $list->addAt_2($index, $list->removeAt_1($secondSwapIndex));
            $list->addAt_2(\JR::i32($secondSwapIndex + 1), $temp);
        }
    }
    public function log_1($list) {
        $S_LABEL = ' s: ';
        $size = $list->size_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->TOTAL_LABEL);
        $stringBuffer->appendint_1($size);
        $index = \JR::i32($size - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            $usedList = $list->objectArray[$index];
            $stringBuffer->append_1($S_LABEL);
            $stringBuffer->appendint_1($usedList->size_0());
        }
        return $stringBuffer->toString_0();
    }
    public function getImmutableInstance_0() {
        return $this->immutableInstance;
    }
    public static function main_1($args) {
        $commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $list->add_1($commonPhoneStrings->ONE);
        $list->add_1($commonPhoneStrings->TWO);
        $list->add_1($commonPhoneStrings->THREE);
        $list->add_1($commonPhoneStrings->FOUR);
        $list->add_1($commonPhoneStrings->FIVE);
        $list->add_1($commonPhoneStrings->SIX);
        $list->add_1($commonPhoneStrings->SEVEN);
        $list->add_1($commonPhoneStrings->EIGHT);
        $list->add_1($commonPhoneStrings->NINE);
        \org\allbinary\util\BasicArrayListUtil::getInstance_0()->reverse_1($list);
        \java\lang\System::$out->println_1($list->toString_0());
    }
}

\org\allbinary\util\BasicArrayListUtil::jclinit();

