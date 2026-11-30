<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\select;

class HtmlSelect extends \org\allbinary\logic\visual\dhtml\html\HtmlTag {
    public $END = null;
    public $STARTSELECT = null;
    public $ENDSELECT = null;
    public $SIZE = null;
    public $NAME = null;
    public $STARTOPTION = null;
    public $SELETED = null;
    public $ENDOPTION = null;
    public $before = null;
    public $name = null;
    public $after = null;
    public $size = null;
    public $selected = null;
    public $options = null;
    public $multiple = null;
    public $isMultipleSelect = false;
    public static $jci_HtmlSelect = false;

    public static function jclinit() {
        if (self::$jci_HtmlSelect) {
            return;
        }
        self::$jci_HtmlSelect = true;
    }

    public function initFields_HtmlSelect() {
        $this->END = '>';
        $this->STARTSELECT = '<SELECT ';
        $this->ENDSELECT = '</SELECT>';
        $this->SIZE = "SIZE=\"";
        $this->NAME = "NAME=\"";
        $this->STARTOPTION = '<OPTION';
        $this->SELETED = 'SELECTED';
        $this->ENDOPTION = '</OPTION>';
        $this->multiple = 'multiple';
        $this->isMultipleSelect = false;
        return $this;
    }
    public function jinit_HtmlSelect_4($before, $size, $name, $after) {
        $this->jinit_HtmlTag_0();
        $this->initFields_HtmlSelect();
        $this->before = $before;
        $this->size = $size;
        $this->name = $name;
        $this->after = $after;
        $this->options = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        return $this;
    }
    public function addOption_1($key) {
        $this->options->add_1($key);
    }
    public function addOptions_1($fileName) {
        try {
            $lineReader = (new \org\allbinary\logic\io\LineReader())->jinit_LineReader_1($fileName);
            while ($lineReader->hasNext_0()) {
                $option = $lineReader->next_0();
                $this->addOption_1($option);
            }
        } catch (\Throwable $jxN69732) {
            $jcN69732 = \JR::caught($jxN69732);
            if (($jcN69732 instanceof \java\lang\Exception)) {
                $e = $jcN69732;
            $this->addOption_1('Error');
            } else {
                throw $jxN69732;
            }
        }
    }
    public function setSelected_1($selected) {
        $this->selected = $selected;
    }
    public function isMultiple_0() {
        return $this->isMultipleSelect;
    }
    public function setMultiple_1($value) {
        $this->isMultipleSelect = $value;
    }
    public function getOptions_0() {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $result = $stringUtil->EMPTY_STRING;
        $optionsArray = $this->options->toArray_0();
        $optionsSize = \count($optionsArray);
        $i = 0;
        for (; ($i < $optionsSize); $i = \JR::i32($i + 1)) {
            $value = $optionsArray[$i];
            if ((($value !== null) && (\JS::compareTo_1($value, $stringUtil->EMPTY_STRING) != 0))) {
                $result = (\JR::str($result) . \JR::s($this->STARTOPTION));
                $result = (\JR::str($result) . \JR::s($this->END));
                $result = (\JR::str($result) . \JR::s($value));
                $result = (\JR::str($result) . \JR::s($this->ENDOPTION));
            }
        }
        return $result;
    }
    public function toString_0() {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $result = $stringUtil->EMPTY_STRING;
        $attributeKeys = $this->otherAttributes->keySet_0()->toArray_0();
        $attributeSize = \count($attributeKeys);
        $result = $this->before;
        $result = (\JR::str($result) . \JR::s($this->STARTSELECT));
        $result = (\JR::str($result) . \JR::s($this->NAME));
        $result = (\JR::str($result) . \JR::s($this->name));
        $result = (\JR::str($result) . "\" ");
        $result = (\JR::str($result) . \JR::s($this->SIZE));
        $result = (\JR::str($result) . \JR::s($this->size));
        $result = (\JR::str($result) . "\" ");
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
        if ($this->isMultiple_0()) {
            $result = (\JR::str($result) . \JR::s(((' ' . \JR::s($this->multiple)) . ' ')));
        }
        $result = (\JR::str($result) . \JR::s($this->END));
        $result = (\JR::str($result) . \JR::str($this->getOptions_0()));
        $result = (\JR::str($result) . \JR::s($this->ENDSELECT));
        $result = (\JR::str($result) . \JR::s($this->after));
        return $result;
    }
}

\org\allbinary\logic\visual\dhtml\html\select\HtmlSelect::jclinit();

