<?php
// Generated Code Do Not Modify
namespace views\generic\address\billing;

class ValidationView extends \views\generic\address\billing\BillingAddressesView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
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
        $this->jinit_BillingAddressesView_1($transformInfoInterface);
        $this->initFields_ValidationView();
        return $this;
    }
    public function isValid_0() {
        $billingAddressesEntity = (new \org\allbinary\data\tables\user\address\billing\BillingAddressesEntity())->jinit_BillingAddressesEntity_1($this->getWeblisketSession_0()->getUserName_0());
        $this->streetAddresses = $billingAddressesEntity->get_0();
        if (($this->streetAddresses === null)) {
            return false;
        }
        if (($this->streetAddresses->size_0() < 1)) {
            return false;
        }
        return true;
    }
    public function validationInfo_0() {
        return 'No Billing Addresses to display.<br />';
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

\views\generic\address\billing\ValidationView::jclinit();

