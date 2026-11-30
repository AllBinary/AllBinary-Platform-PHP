<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\head\meta;

class HtmlMetaAttributeValuesData extends \java\lang\Object_ {
    public $ABSTRACT = null;
    public $DESCRIPTION = null;
    public $KEYWORDS = null;
    public static $jci_HtmlMetaAttributeValuesData = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HtmlMetaAttributeValuesData) {
            return;
        }
        self::$jci_HtmlMetaAttributeValuesData = true;
        self::$instance = (new \org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeValuesData())->jinit_HtmlMetaAttributeValuesData_0();
    }

    public function initFields_HtmlMetaAttributeValuesData() {
        $this->ABSTRACT = 'abstract';
        $this->DESCRIPTION = 'description';
        $this->KEYWORDS = 'keywords';
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HtmlMetaAttributeValuesData_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlMetaAttributeValuesData();
        return $this;
    }
}

\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeValuesData::jclinit();

