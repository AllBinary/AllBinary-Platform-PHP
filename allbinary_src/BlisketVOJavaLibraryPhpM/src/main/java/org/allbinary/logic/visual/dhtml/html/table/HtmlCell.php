<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\table;

class HtmlCell extends \org\allbinary\logic\visual\dhtml\html\HtmlTag {
    public $END = null;
    public $START = null;
    public $ENDTAG = null;
    public $HEIGHT = null;
    public $WIDTH = null;
    public $height = null;
    public $width = null;
    public $before = null;
    public $body = null;
    public $after = null;
    public static $jci_HtmlCell = false;

    public static function jclinit() {
        if (self::$jci_HtmlCell) {
            return;
        }
        self::$jci_HtmlCell = true;
    }

    public function initFields_HtmlCell() {
        $this->END = '>';
        $this->START = '<td ';
        $this->ENDTAG = '</td>';
        $this->HEIGHT = 'height';
        $this->WIDTH = 'width';
        return $this;
    }
    public function jinit_HtmlCell_4($before, $width, $height, $after) {
        $this->jinit_HtmlTag_0();
        $this->initFields_HtmlCell();
        $this->before = \JR::newString($before);
        $this->after = \JR::newString($after);
        $this->height = \JR::newString($height);
        $this->width = \JR::newString($width);
        $this->addAttribute_2($this->HEIGHT, $this->height);
        $this->addAttribute_2($this->WIDTH, $this->width);
        return $this;
    }
    public function addText_1($body) {
        $this->body = $body;
    }
    public function toString_0() {
        $stringUtil = \org\allbinary\logic\string\StringUtil::getInstance_0();
        $result = $stringUtil->EMPTY_STRING;
        $attributeKeys = $this->otherAttributes->keySet_0()->toArray_0();
        $attributeSize = \count($attributeKeys);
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
        $result = (\JR::str($result) . \JR::s($this->body));
        $result = (\JR::str($result) . \JR::s($this->ENDTAG));
        $result = (\JR::str($result) . \JR::s($this->after));
        return $result;
    }
}

\org\allbinary\logic\visual\dhtml\html\table\HtmlCell::jclinit();

