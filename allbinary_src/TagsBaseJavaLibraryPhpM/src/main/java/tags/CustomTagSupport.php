<?php
// Generated Code Do Not Modify
namespace tags;

class CustomTagSupport extends \javax\servlet\jsp\tagext\TagSupport {
    public $commonStrings = null;
    public $tagStrings = null;
    public static $jci_CustomTagSupport = false;

    public static function jclinit() {
        if (self::$jci_CustomTagSupport) {
            return;
        }
        self::$jci_CustomTagSupport = true;
    }

    public function initFields_CustomTagSupport() {
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->tagStrings = \tags\TagStrings::getInstance_0();
        return $this;
    }

    public function jinit_CustomTagSupport_0() {
        $this->jinit_TagSupport_0();
        $this->initFields_CustomTagSupport();
        return $this;
    }
}

\tags\CustomTagSupport::jclinit();

