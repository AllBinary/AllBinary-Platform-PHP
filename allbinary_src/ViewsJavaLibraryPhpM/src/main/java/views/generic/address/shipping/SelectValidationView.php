<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class SelectValidationView extends \views\generic\address\shipping\ShippingAddressView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_SelectValidationView = false;

    public static function jclinit() {
        if (self::$jci_SelectValidationView) {
            return;
        }
        self::$jci_SelectValidationView = true;
    }

    public function initFields_SelectValidationView() {
        return $this;
    }
    public function jinit_SelectValidationView_1($transformInfoInterface) {
        $this->jinit_ShippingAddressView_1($transformInfoInterface);
        $this->initFields_SelectValidationView();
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

\views\generic\address\shipping\SelectValidationView::jclinit();

