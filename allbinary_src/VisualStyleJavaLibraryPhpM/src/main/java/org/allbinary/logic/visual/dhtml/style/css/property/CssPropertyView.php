<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\style\css\property;

class CssPropertyView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $commonStrings = null;
    public $cssProperty = null;
    public static $jci_CssPropertyView = false;

    public static function jclinit() {
        if (self::$jci_CssPropertyView) {
            return;
        }
        self::$jci_CssPropertyView = true;
    }

    public function initFields_CssPropertyView() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_CssPropertyView_1_String($name) {
        $this->jinit_Object_0();
        $this->initFields_CssPropertyView();
        $this->cssProperty = (new \org\allbinary\logic\visual\dhtml\style\css\property\CssProperty())->jinit_CssProperty_1($name);
        return $this;
    }
    public function jinit_CssPropertyView_1_Node($node) {
        $this->jinit_Object_0();
        $this->initFields_CssPropertyView();
        $this->cssProperty = (new \org\allbinary\logic\visual\dhtml\style\css\property\CssProperty())->jinit_CssProperty_1($node);
        return $this;
    }
    public function jinit_CssPropertyView_1_CssProperty($cssProperty) {
        $this->jinit_Object_0();
        $this->initFields_CssPropertyView();
        $this->cssProperty = $cssProperty;
        return $this;
    }
    public function getProperty_0() {
        return $this->cssProperty;
    }
    public function toXmlNode_1($document) {
        return $this->cssProperty->toXmlNode_1($document);
    }
    public function jinit_CssPropertyView_1($a1) {
        if (\JR::isStr($a1)) {
            return $this->jinit_CssPropertyView_1_String($a1);
        }
        if (\JR::isA($a1, 'Node')) {
            return $this->jinit_CssPropertyView_1_Node($a1);
        }
        if (\JR::isA($a1, 'CssProperty')) {
            return $this->jinit_CssPropertyView_1_CssProperty($a1);
        }
        return $this->jinit_CssPropertyView_1_String($a1);
    }
}

\org\allbinary\logic\visual\dhtml\style\css\property\CssPropertyView::jclinit();

