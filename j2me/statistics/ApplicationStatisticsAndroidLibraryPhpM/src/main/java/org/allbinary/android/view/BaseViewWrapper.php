<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\view;

class BaseViewWrapper extends \java\lang\Object_ {
    public static $jci_BaseViewWrapper = false;
    public static $NULL_VIEW_WRAPPER = null;

    public static function jclinit() {
        if (self::$jci_BaseViewWrapper) {
            return;
        }
        self::$jci_BaseViewWrapper = true;
        self::$NULL_VIEW_WRAPPER = (new \org\allbinary\android\view\BaseViewWrapper())->jinit_BaseViewWrapper_0();
    }

    public function initFields_BaseViewWrapper() {
        return $this;
    }

    public function jinit_BaseViewWrapper_0() {
        $this->jinit_Object_0();
        $this->initFields_BaseViewWrapper();
        return $this;
    }
    public function invalidate_0() {
    }
    public function postInvalidate_0() {
    }
}

\org\allbinary\android\view\BaseViewWrapper::jclinit();

