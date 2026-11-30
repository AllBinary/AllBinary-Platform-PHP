<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class TagHelper extends \java\lang\Object_ implements \admin\taghelpers\TagHelperInterface {
    public $commonStrings = null;
    public static $jci_TagHelper = false;

    public static function jclinit() {
        if (self::$jci_TagHelper) {
            return;
        }
        self::$jci_TagHelper = true;
    }

    public function initFields_TagHelper() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }

    public function jinit_TagHelper_0() {
        $this->jinit_Object_0();
        $this->initFields_TagHelper();
        return $this;
    }
}

\admin\taghelpers\TagHelper::jclinit();

