<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class SetValidationView extends \views\generic\address\shipping\ShippingAddressView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_SetValidationView = false;

    public static function jclinit() {
        if (self::$jci_SetValidationView) {
            return;
        }
        self::$jci_SetValidationView = true;
    }

    public function initFields_SetValidationView() {
        return $this;
    }
    public function jinit_SetValidationView_1($transformInfoInterface) {
        $this->jinit_ShippingAddressView_1($transformInfoInterface);
        $this->initFields_SetValidationView();
        return $this;
    }
    public function isValid_0() {
        return true;
    }
    public function validationInfo_0() {
        return \org\allbinary\globals\MESSAGES::$CONTACTADMIN;
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\generic\address\shipping\SetValidationView::jclinit();

