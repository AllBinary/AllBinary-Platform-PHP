<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class EditValidationView extends \views\generic\address\shipping\ShippingAddressView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $value = null;
    public static $jci_EditValidationView = false;

    public static function jclinit() {
        if (self::$jci_EditValidationView) {
            return;
        }
        self::$jci_EditValidationView = true;
    }

    public function initFields_EditValidationView() {
        return $this;
    }
    public function jinit_EditValidationView_1($transformInfoInterface) {
        $this->jinit_ShippingAddressView_1($transformInfoInterface);
        $this->initFields_EditValidationView();
        $httpTransformInfoInterface = $this->getTransformInfoInterface_0();
        $this->value = $httpTransformInfoInterface->getPageContext_0()->getRequest_0()->getParameter_1(\org\allbinary\business\user\address\StreetAddressData::$ID);
        return $this;
    }
    public function isValid_0() {
        if (($this->getWeblisketSession_0()->getUserName_0() !== null)) {
            return false;
        }
        $billingAddressesEntity = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($this->getWeblisketSession_0()->getUserName_0());
        $this->streetAddress = $billingAddressesEntity->get_1(\JR::box('Integer', $this->value));
        if (($this->streetAddress === null)) {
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

\views\generic\address\shipping\EditValidationView::jclinit();

