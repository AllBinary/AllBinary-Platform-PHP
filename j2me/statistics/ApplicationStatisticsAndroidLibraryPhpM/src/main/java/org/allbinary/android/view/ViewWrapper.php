<?php
// Generated Code Do Not Modify
namespace org\allbinary\android\view;

class ViewWrapper extends \org\allbinary\android\view\BaseViewWrapper {
    public $view = null;
    public static $jci_ViewWrapper = false;

    public static function jclinit() {
        if (self::$jci_ViewWrapper) {
            return;
        }
        self::$jci_ViewWrapper = true;
    }

    public function initFields_ViewWrapper() {
        return $this;
    }
    public function jinit_ViewWrapper_1($view) {
        $this->jinit_BaseViewWrapper_0();
        $this->initFields_ViewWrapper();
        $this->view = $view;
        return $this;
    }
    public function invalidate_0() {
        $this->view->invalidate_0();
    }
    public function postInvalidate_0() {
        $this->view->postInvalidate_0();
    }
}

\org\allbinary\android\view\ViewWrapper::jclinit();

