<?php
// Generated Code Do Not Modify
namespace views\generic\basket;

class ValidationView extends \views\generic\basket\BasketView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_ValidationView = false;

    public static function jclinit() {
        if (self::$jci_ValidationView) {
            return;
        }
        self::$jci_ValidationView = true;
    }

    public function initFields_ValidationView() {
        return $this;
    }
    public function jinit_ValidationView_1($transformInfoInterface) {
        $this->jinit_BasketView_1($transformInfoInterface);
        $this->initFields_ValidationView();
        return $this;
    }
    public function isValid_0() {
        return true;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        return \org\allbinary\globals\MESSAGES::$CONTACTADMIN;
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\generic\basket\ValidationView::jclinit();

