<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class ValidationView extends \views\generic\address\shipping\ShippingAddressesView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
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
        $this->jinit_ShippingAddressesView_1($transformInfoInterface);
        $this->initFields_ValidationView();
        return $this;
    }
    public function isValid_0() {
        $billingAddressesEntity = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($this->getWeblisketSession_0()->getUserName_0());
        $this->streetAddressList = $billingAddressesEntity->get_0();
        if (($this->streetAddressList === null)) {
            return false;
        }
        $size = $this->streetAddressList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $streetAddress = $this->streetAddressList->get_1($index);
            if ((\JR::same($streetAddress->isValid_0(), false))) {
                $this->streetAddressList->remove_1($streetAddress);
            }
        }
        if (($this->streetAddressList->size_0() < 1)) {
            return false;
        }
        return true;
    }
    public function validationInfo_0() {
        return 'No Shipping Addresses to display.<br />';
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

\views\generic\address\shipping\ValidationView::jclinit();

