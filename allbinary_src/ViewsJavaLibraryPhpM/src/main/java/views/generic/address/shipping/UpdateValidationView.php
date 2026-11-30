<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class UpdateValidationView extends \views\generic\address\shipping\ShippingAddressView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_UpdateValidationView = false;

    public static function jclinit() {
        if (self::$jci_UpdateValidationView) {
            return;
        }
        self::$jci_UpdateValidationView = true;
    }

    public function initFields_UpdateValidationView() {
        return $this;
    }
    public function jinit_UpdateValidationView_1($transformInfoInterface) {
        $this->jinit_ShippingAddressView_1($transformInfoInterface);
        $this->initFields_UpdateValidationView();
        return $this;
    }
    public function isValid_0() {
        $this->streetAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_1($this->getRequest_0());
        if ((\JR::same($this->streetAddress->isValid_0(), false))) {
            return false;
        }
        return $this->streetAddress->isValid_0();
    }
    public function validationInfo_0() {
        return $this->streetAddress->validationInfo_0();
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

\views\generic\address\shipping\UpdateValidationView::jclinit();

