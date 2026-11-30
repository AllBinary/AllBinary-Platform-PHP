<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\dhtml\html;

class HtmlTag extends \java\lang\Object_ {
    public $otherAttributes = null;
    public static $jci_HtmlTag = false;

    public static function jclinit() {
        if (self::$jci_HtmlTag) {
            return;
        }
        self::$jci_HtmlTag = true;
    }

    public function initFields_HtmlTag() {
        return $this;
    }
    public function jinit_HtmlTag_0() {
        $this->jinit_Object_0();
        $this->initFields_HtmlTag();
        $this->otherAttributes = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        return $this;
    }
    public function addAttribute_2($key, $value) {
        $this->otherAttributes->put_2($key, $value);
    }
}

\org\allbinary\logic\visual\dhtml\html\HtmlTag::jclinit();

