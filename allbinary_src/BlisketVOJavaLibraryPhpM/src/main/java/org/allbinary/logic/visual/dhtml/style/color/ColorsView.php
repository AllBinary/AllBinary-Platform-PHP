<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\color;

class ColorsView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $commonPhoneStrings = null;
    public $HEXRADIX = 0;
    public $MAX = 0;
    public $delta = 0;
    public static $jci_ColorsView = false;

    public static function jclinit() {
        if (self::$jci_ColorsView) {
            return;
        }
        self::$jci_ColorsView = true;
    }

    public function initFields_ColorsView() {
        $this->commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        $this->HEXRADIX = 16;
        $this->MAX = 255;
        $this->delta = 20;
        return $this;
    }
    public function jinit_ColorsView_0() {
        $this->jinit_Object_0();
        $this->initFields_ColorsView();
        return $this;
    }
    public function getColorNode_4($document, $redIndex, $greenIndex, $blueIndex) {
        $hexColorStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        if (($redIndex < $this->HEXRADIX)) {
            $hexColorStringBuffer->append_1($this->commonPhoneStrings->ZERO);
        }
        $hexColorStringBuffer->append_1(\java\lang\Integer::toString_2($redIndex, $this->HEXRADIX));
        if (($greenIndex < $this->HEXRADIX)) {
            $hexColorStringBuffer->append_1($this->commonPhoneStrings->ZERO);
        }
        $hexColorStringBuffer->append_1(\java\lang\Integer::toString_2($greenIndex, $this->HEXRADIX));
        if (($blueIndex < $this->HEXRADIX)) {
            $hexColorStringBuffer->append_1($this->commonPhoneStrings->ZERO);
        }
        $hexColorStringBuffer->append_1(\java\lang\Integer::toString_2($blueIndex, $this->HEXRADIX));
        $colorNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\dhtml\style\color\ColorData::getInstance_0()->NAME, $hexColorStringBuffer->toString_0());
        return $colorNode;
    }
    public function toXmlNode_1($document) {
        $node = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\dhtml\style\color\ColorsData::getInstance_0()->NAME, 'RGB Colors In Hex');
        $blackNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\dhtml\style\color\ColorData::getInstance_0()->NAME, '000000');
        $node->appendChild_1($blackNode);
        $index = 0;
        for (; ($index < $this->MAX); $index = \JR::i32($index + $this->delta)) {
            $hexColorStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if (($index < $this->HEXRADIX)) {
                $hexColorStringBuffer->append_1($this->commonPhoneStrings->ZERO);
            }
            $hexColorStringBuffer->append_1(\java\lang\Integer::toString_2($index, $this->HEXRADIX));
            if (($index < $this->HEXRADIX)) {
                $hexColorStringBuffer->append_1($this->commonPhoneStrings->ZERO);
            }
            $hexColorStringBuffer->append_1(\java\lang\Integer::toString_2($index, $this->HEXRADIX));
            if (($index < $this->HEXRADIX)) {
                $hexColorStringBuffer->append_1($this->commonPhoneStrings->ZERO);
            }
            $hexColorStringBuffer->append_1(\java\lang\Integer::toString_2($index, $this->HEXRADIX));
            $colorNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\dhtml\style\color\ColorData::getInstance_0()->NAME, $hexColorStringBuffer->toString_0());
            $node->appendChild_1($colorNode);
        }
        $whiteNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\logic\visual\dhtml\style\color\ColorData::getInstance_0()->NAME, 'FFFFFF');
        $node->appendChild_1($whiteNode);
        $blueIndex = \JR::idiv($this->MAX, 2);
        for (; ($blueIndex < $this->MAX); $blueIndex = \JR::i32($blueIndex + $this->delta)) {
            $greenIndex = 0;
            for (; ($greenIndex < \JR::idiv($this->MAX, 2)); $greenIndex = \JR::i32($greenIndex + $this->delta)) {
                $redIndex = 0;
                for (; ($redIndex < \JR::idiv($this->MAX, 2)); $redIndex = \JR::i32($redIndex + $this->delta)) {
                    $node->appendChild_1($this->getColorNode_4($document, $redIndex, $greenIndex, $blueIndex));
                }
            }
        }
        $redIndex = \JR::idiv($this->MAX, 2);
        for (; ($redIndex < $this->MAX); $redIndex = \JR::i32($redIndex + $this->delta)) {
            $greenIndex = 0;
            for (; ($greenIndex < \JR::idiv($this->MAX, 2)); $greenIndex = \JR::i32($greenIndex + $this->delta)) {
                $blueIndex = 0;
                for (; ($blueIndex < \JR::idiv($this->MAX, 2)); $blueIndex = \JR::i32($blueIndex + $this->delta)) {
                    $node->appendChild_1($this->getColorNode_4($document, $redIndex, $greenIndex, $blueIndex));
                }
            }
        }
        $greenIndex = \JR::idiv($this->MAX, 2);
        for (; ($greenIndex < $this->MAX); $greenIndex = \JR::i32($greenIndex + $this->delta)) {
            $redIndex = 0;
            for (; ($redIndex < \JR::idiv($this->MAX, 2)); $redIndex = \JR::i32($redIndex + $this->delta)) {
                $blueIndex = 0;
                for (; ($blueIndex < \JR::idiv($this->MAX, 2)); $blueIndex = \JR::i32($blueIndex + $this->delta)) {
                    $node->appendChild_1($this->getColorNode_4($document, $redIndex, $greenIndex, $blueIndex));
                }
            }
        }
        $greenIndex = 0;
        for (; ($greenIndex < $this->MAX); $greenIndex = \JR::i32($greenIndex + \JR::i32(2 * $this->delta))) {
            $redIndex = 0;
            for (; ($redIndex < $this->MAX); $redIndex = \JR::i32($redIndex + \JR::i32(2 * $this->delta))) {
                $blueIndex = 0;
                for (; ($blueIndex < $this->MAX); $blueIndex = \JR::i32($blueIndex + \JR::i32(2 * $this->delta))) {
                    $node->appendChild_1($this->getColorNode_4($document, $redIndex, $greenIndex, $blueIndex));
                }
            }
        }
        return $node;
    }
}

\org\allbinary\logic\visual\dhtml\style\color\ColorsView::jclinit();

