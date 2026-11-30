<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class NewValidationView extends \views\generic\address\shipping\ShippingAddressView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_NewValidationView = false;

    public static function jclinit() {
        if (self::$jci_NewValidationView) {
            return;
        }
        self::$jci_NewValidationView = true;
    }

    public function initFields_NewValidationView() {
        return $this;
    }
    public function jinit_NewValidationView_1($transformInfoInterface) {
        $this->jinit_ShippingAddressView_1($transformInfoInterface);
        $this->initFields_NewValidationView();
        return $this;
    }
    public function isValid_0() {
        $this->streetAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_0();
        return true;
    }
    public function validationInfo_0() {
        return 'Please contact the administrator.';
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

\views\generic\address\shipping\NewValidationView::jclinit();

