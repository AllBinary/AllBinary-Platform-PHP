<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\table;

class HtmlTable extends \org\allbinary\logic\visual\dhtml\html\HtmlTag {
    public $END = null;
    public $START = null;
    public $ENDTAG = null;
    public $CLASS = null;
    public $DIRECTION = null;
    public $ID = null;
    public $LANG = null;
    public $UNITS = null;
    public $BORDER = null;
    public $CELLPADDING = null;
    public $CELLSPACING = null;
    public $COLS = null;
    public $FLOAT = null;
    public $FRAME = null;
    public $RULES = null;
    public $STYLE = null;
    public $BORDERCOLLAPSE = null;
    public $numberOfColumns = 0;
    public $before = null;
    public $border = null;
    public $cellpadding = null;
    public $cellspacing = null;
    public $style = null;
    public $name = null;
    public $after = null;
    public $htmlRowsVector = null;
    public static $jci_HtmlTable = false;

    public static function jclinit() {
        if (self::$jci_HtmlTable) {
            return;
        }
        self::$jci_HtmlTable = true;
    }

    public function initFields_HtmlTable() {
        $this->END = '>';
        $this->START = '<table ';
        $this->ENDTAG = '</table>';
        $this->CLASS = 'class';
        $this->DIRECTION = 'dir';
        $this->ID = 'id';
        $this->LANG = 'lang';
        $this->UNITS = 'units';
        $this->BORDER = 'border';
        $this->CELLPADDING = 'cellpadding';
        $this->CELLSPACING = 'cellspacing';
        $this->COLS = 'cols';
        $this->FLOAT = 'float';
        $this->FRAME = 'frame';
        $this->RULES = 'rules';
        $this->STYLE = 'style';
        $this->BORDERCOLLAPSE = 'border-collapse: collapse';
        $this->numberOfColumns = 0;
        return $this;
    }
    public function jinit_HtmlTable_4($before, $cellpadding, $cellspacing, $after) {
        $this->jinit_HtmlTag_0();
        $this->initFields_HtmlTable();
        $this->before = $before;
        $this->cellpadding = $cellpadding;
        $this->cellspacing = $cellspacing;
        $this->after = $after;
        $this->htmlRowsVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->addAttribute_2($this->BORDER, \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO);
        $this->addAttribute_2($this->CELLPADDING, $this->cellpadding);
        $this->addAttribute_2($this->CELLSPACING, $this->cellspacing);
        $this->addAttribute_2($this->STYLE, $this->BORDERCOLLAPSE);
        return $this;
    }
    public function addRow_1($htmlRow) {
        if (($this->numberOfColumns < $htmlRow->getNumberOfColumns_0())) {
            $this->numberOfColumns = $htmlRow->getNumberOfColumns_0();
        }
        $this->htmlRowsVector->add_1($htmlRow);
    }
    public function toString_0() {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $result = $stringUtil->EMPTY_STRING;
        $attributeKeys = $this->otherAttributes->keySet_0()->toArray_0();
        $result = $this->before;
        $result = (\JR::str($result) . \JR::s($this->START));
        $result = (\JR::str($result) . ' ');
        $i = 0;
        for (; ($i < \count($attributeKeys)); $i = \JR::i32($i + 1)) {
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
        $size = $this->htmlRowsVector->size_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $result = (\JR::str($result) . \JR::s(\JV::toString_0($this->htmlRowsVector->get_1($i))));
            $result = (\JR::str($result) . ' ');
        }
        $result = (\JR::str($result) . \JR::s($this->ENDTAG));
        $result = (\JR::str($result) . \JR::s($this->after));
        return $result;
    }
}

\org\allbinary\logic\visual\dhtml\html\table\HtmlTable::jclinit();

