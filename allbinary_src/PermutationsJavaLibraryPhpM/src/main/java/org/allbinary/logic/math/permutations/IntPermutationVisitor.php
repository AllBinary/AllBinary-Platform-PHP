<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\math\permutations;

class IntPermutationVisitor extends \org\allbinary\logic\util\visitor\Visitor {
    public $data = null;
    public $stringBuilder = null;
    public static $jci_IntPermutationVisitor = false;

    public static function jclinit() {
        if (self::$jci_IntPermutationVisitor) {
            return;
        }
        self::$jci_IntPermutationVisitor = true;
    }

    public function initFields_IntPermutationVisitor() {
        $this->stringBuilder = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        return $this;
    }
    public function jinit_IntPermutationVisitor_1($data) {
        $this->jinit_Visitor_0();
        $this->initFields_IntPermutationVisitor();
        $this->data = $data;
        return $this;
    }
    public function visit_1($anyType) {
        $this->stringBuilder->delete_2(0, $this->stringBuilder->length_0());
        $this->print_2($this->data, $this->stringBuilder);
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }
    public function print_1($data) {
        $stringBuilder = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $this->print_2($data, $stringBuilder);
    }
    public function print_2($data, $stringBuilder) {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $size = \count($data);
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $stringBuilder->appendint_1($data[$i]);
            $stringBuilder->append_1($commonSeps->SPACE);
        }
        \java\lang\System::$out->println_1($stringBuilder->toString_0());
    }
}

\org\allbinary\logic\math\permutations\IntPermutationVisitor::jclinit();

