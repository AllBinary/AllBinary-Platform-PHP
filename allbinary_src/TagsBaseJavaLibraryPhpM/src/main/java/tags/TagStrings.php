<?php
// Generated Code Do Not Modify
namespace tags;

class TagStrings extends \java\lang\Object_ {
    public $DO_START_TAG = null;
    public static $jci_TagStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TagStrings) {
            return;
        }
        self::$jci_TagStrings = true;
        self::$instance = (new \tags\TagStrings())->jinit_TagStrings_0();
    }

    public function initFields_TagStrings() {
        $this->DO_START_TAG = 'doStartTag';
        return $this;
    }

    public function jinit_TagStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_TagStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\tags\TagStrings::jclinit();

