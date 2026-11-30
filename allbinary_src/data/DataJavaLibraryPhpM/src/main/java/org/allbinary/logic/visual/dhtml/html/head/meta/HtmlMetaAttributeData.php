<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html\head\meta;

class HtmlMetaAttributeData extends \java\lang\Object_ {
    public $id = 0;
    public $name = null;
    public static $jci_HtmlMetaAttributeData = false;

    public static function jclinit() {
        if (self::$jci_HtmlMetaAttributeData) {
            return;
        }
        self::$jci_HtmlMetaAttributeData = true;
    }

    public function initFields_HtmlMetaAttributeData() {
        return $this;
    }
    public function jinit_HtmlMetaAttributeData_2($id, $value) {
        $this->jinit_Object_0();
        $this->initFields_HtmlMetaAttributeData();
        $this->name = $value;
        $this->id = $id;
        return $this;
    }
    public function equals_1($htmlMetaAttributeData) {
        if (($htmlMetaAttributeData->id == $this->id)) {
            return true;
        } else {
            return false;
        }
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\logic\visual\dhtml\html\head\meta\HtmlMetaAttributeData::jclinit();

