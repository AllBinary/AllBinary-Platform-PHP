<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math\permutations;

class OrderedIntArrayPermutationUtil extends \java\lang\Object_ {
    public $TOTAL_ITERATIONS_TABLE = null;
    public $FINISHED = null;
    public static $jci_OrderedIntArrayPermutationUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_OrderedIntArrayPermutationUtil) {
            return;
        }
        self::$jci_OrderedIntArrayPermutationUtil = true;
        self::$instance = (new \org\allbinary\logic\math\permutations\OrderedIntArrayPermutationUtil())->jinit_OrderedIntArrayPermutationUtil_0();
    }

    public function initFields_OrderedIntArrayPermutationUtil() {
        $this->TOTAL_ITERATIONS_TABLE = 'Total Iterations: ';
        $this->FINISHED = "\nFINISHED";
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_OrderedIntArrayPermutationUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_OrderedIntArrayPermutationUtil();
        return $this;
    }
    public function getNext_1($data) {
        $length = \count($data);
        $i = \JR::i32($length - 1);
        while (($data[\JR::i32($i - 1)] >= $data[$i])) {
            $i = \JR::i32($i - 1);
        }
        $j = $length;
        while (($data[\JR::i32($j - 1)] <= $data[\JR::i32($i - 1)])) {
            $j = \JR::i32($j - 1);
        }
        $this->swap_3($data, \JR::i32($i - 1), \JR::i32($j - 1));
        $i = \JR::i32($i + 1);
        $j = $length;
        while (($i < $j)) {
            $this->swap_3($data, \JR::i32($i - 1), \JR::i32($j - 1));
            $i = \JR::i32($i + 1);
            $j = \JR::i32($j - 1);
        }
    }
    public function swap_3($data, $a, $b) {
        $temp = $data[$a];
        $data[$a] = $data[$b];
        $data[$b] = $temp;
    }
    public function factorial_1($dataLength) {
        $temp = 1;
        if (($dataLength > 1)) {
            $i = 1;
            for (; ($i <= $dataLength); $i = \JR::i32($i + 1)) {
                $temp = \JR::lmul($temp, $i);
            }
        }
        return $temp;
    }
    public function generate_2($data, $visitor) {
        $iterations = $this->factorial_1(\count($data));
        \java\lang\System::$out->print_1($this->TOTAL_ITERATIONS_TABLE);
        \java\lang\System::$out->println_1($iterations);
        $count = 0;
        for (; ($count < \JR::lsub($iterations, 1)); $count = \JR::ladd($count, +1)) {
            $this->getNext_1($data);
            $visitor->visit_1($this);
        }
        \java\lang\System::$out->println_1($this->FINISHED);
    }
    public static function main_1($args) {
        $TOTAL = 3;
        $data = \JR::newArray($TOTAL, 0);
        $i = 0;
        for (; ($i < $TOTAL); $i = \JR::i32($i + 1)) {
            $data[$i] = $i;
        }
        $permutationVisitor = (new \org\allbinary\logic\math\permutations\IntPermutationVisitor())->jinit_IntPermutationVisitor_1($data);
        $ORIGINAL_DATA_LABEL = 'Original Data: ';
        \java\lang\System::$out->print_1($ORIGINAL_DATA_LABEL);
        $permutationVisitor->print_2($data, (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0());
        \org\allbinary\logic\math\permutations\OrderedIntArrayPermutationUtil::getInstance_0()->generate_2($data, $permutationVisitor);
    }
}

\org\allbinary\logic\math\permutations\OrderedIntArrayPermutationUtil::jclinit();

