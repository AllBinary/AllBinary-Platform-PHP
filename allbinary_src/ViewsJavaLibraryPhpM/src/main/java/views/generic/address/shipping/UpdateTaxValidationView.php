<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class UpdateTaxValidationView extends \views\generic\address\shipping\ShippingAddressView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public static $jci_UpdateTaxValidationView = false;

    public static function jclinit() {
        if (self::$jci_UpdateTaxValidationView) {
            return;
        }
        self::$jci_UpdateTaxValidationView = true;
    }

    public function initFields_UpdateTaxValidationView() {
        return $this;
    }
    public function jinit_UpdateTaxValidationView_1($transformInfoInterface) {
        $this->jinit_ShippingAddressView_1($transformInfoInterface);
        $this->initFields_UpdateTaxValidationView();
        return $this;
    }
    public function isValid_0() {
        $this->streetAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_1($this->getRequest_0());
        $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getTransformInfoInterface_0()->getStoreName_0());
        if ((\JR::same(\org\allbinary\business\user\commerce\money\tax\TaxFactory::getInstance_0()->getInstance_2($this->abeClientInformation, $storeFrontInterface)->isValid_2($this->streetAddress, $storeFrontInterface), false))) {
            return false;
        }
        $billingAddressesEntity = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($this->getWeblisketSession_0()->getUserName_0());
        $streetAddressList = $billingAddressesEntity->get_0();
        if (($streetAddressList === null)) {
            return false;
        }
        $count = 0;
        $size = $streetAddressList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $aStreetAddress = $streetAddressList->get_1($index);
            if ((\JS::compareTo_1($aStreetAddress->getName_0(), \org\allbinary\business\user\address\ShippingAddressData::$TAX) == 0)) {
                $count = \JR::i32($count + 1);
            }
        }
        if (($count != 1)) {
            return false;
        }
        return true;
    }
    public function validationInfo_0() {
        return 'Unable to update tax location.';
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

\views\generic\address\shipping\UpdateTaxValidationView::jclinit();

