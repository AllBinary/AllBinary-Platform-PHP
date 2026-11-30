<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\table;

class HtmlRow extends \org\allbinary\logic\visual\dhtml\html\HtmlTag {
    public $END = null;
    public $START = null;
    public $ENDTAG = null;
    public $numberOfColumns = 0;
    public $before = null;
    public $after = null;
    public $htmlCellsVector = null;
    public static $jci_HtmlRow = false;

    public static function jclinit() {
        if (self::$jci_HtmlRow) {
            return;
        }
        self::$jci_HtmlRow = true;
    }

    public function initFields_HtmlRow() {
        $this->END = '>';
        $this->START = '<tr ';
        $this->ENDTAG = '</tr>';
        $this->numberOfColumns = 0;
        return $this;
    }
    public function jinit_HtmlRow_2($before, $after) {
        $this->jinit_HtmlTag_0();
        $this->initFields_HtmlRow();
        $this->before = \JR::newString($before);
        $this->after = \JR::newString($after);
        $this->htmlCellsVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function addCell_1($htmlCell) {
        $this->htmlCellsVector->add_1($htmlCell);
        $this->numberOfColumns = \JR::i32($this->numberOfColumns + 1);
    }
    public function getNumberOfColumns_0() {
        return $this->numberOfColumns;
    }
    public function toString_0() {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $result = $stringUtil->EMPTY_STRING;
        $attributeKeys = $this->otherAttributes->keySet_0()->toArray_0();
        $attributeSize = \count($attributeKeys);
        $cellSize = $this->htmlCellsVector->size_0();
        $result = $this->before;
        $result = (\JR::str($result) . \JR::s($this->START));
        $result = (\JR::str($result) . ' ');
        $i = 0;
        for (; ($i < $attributeSize); $i = \JR::i32($i + 1)) {
            $key = $attributeKeys[$i];
            $value = $this->otherAttributes->get_1($key);
            if ((($value !== null) && (\JS::compareTo_1($value, $stringUtil->EMPTY_STRING) != 0))) {
                $result = (\JR::str($result) . \JR::s($key));
                $result = (\JR::str($result) . "=\"");
                $result = (\JR::str($result) . \JR::s($value));
                $result = (\JR::str($result) . "\" ");
            }
        }
        $result = (\JR::str($result) . \JR::s($this->END));
        $i = 0;
        for (; ($i < $cellSize); $i = \JR::i32($i + 1)) {
            $result = (\JR::str($result) . \JR::s(\JV::toString_0($this->htmlCellsVector->get_1($i))));
            $result = (\JR::str($result) . ' ');
        }
        $result = (\JR::str($result) . \JR::s($this->ENDTAG));
        $result = (\JR::str($result) . \JR::s($this->after));
        return $result;
    }
}

\org\allbinary\logic\visual\dhtml\html\table\HtmlRow::jclinit();

