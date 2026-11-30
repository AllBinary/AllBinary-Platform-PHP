<?php
// Generated Code Do Not Modify
namespace views\generic\address\shipping;

class AddTaxValidationView extends \views\generic\address\shipping\ShippingAddressView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_AddTaxValidationView = false;

    public static function jclinit() {
        if (self::$jci_AddTaxValidationView) {
            return;
        }
        self::$jci_AddTaxValidationView = true;
    }

    public function initFields_AddTaxValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AddTaxValidationView_1($transformInfoInterface) {
        $this->jinit_ShippingAddressView_1($transformInfoInterface);
        $this->initFields_AddTaxValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $this->streetAddress = (new \org\allbinary\business\user\address\StreetAddress())->jinit_StreetAddress_1($this->getRequest_0());
            $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getTransformInfoInterface_0()->getStoreName_0());
            $taxInterface = \org\allbinary\business\user\commerce\money\tax\TaxFactory::getInstance_0()->getInstance_2($this->abeClientInformation, $storeFrontInterface);
            if (($taxInterface === null)) {
                return false;
            }
            if ((\JR::same($taxInterface->isValid_2($this->streetAddress, $storeFrontInterface), false))) {
                return false;
            }
            $billingAddressesEntity = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($this->getWeblisketSession_0()->getUserName_0());
            $streetAddressList = $billingAddressesEntity->get_0();
            if (($streetAddressList === null)) {
                return false;
            }
            $size = $streetAddressList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $aStreetAddress = $streetAddressList->get_1($index);
                if ((\JS::compareTo_1($aStreetAddress->getName_0(), \org\allbinary\business\user\address\ShippingAddressData::$TAX) == 0)) {
                    return false;
                }
            }
            return true;
        } catch (\Throwable $jxN75153) {
            $jcN75153 = \JR::caught($jxN75153);
            if (($jcN75153 instanceof \java\lang\Exception)) {
                $e = $jcN75153;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to validate', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN75153;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getTransformInfoInterface_0()->getStoreName_0());
            $taxInterface = \org\allbinary\business\user\commerce\money\tax\TaxFactory::getInstance_0()->getInstance_2($this->abeClientInformation, $storeFrontInterface);
            if (($taxInterface === null)) {
                $stringBuffer->append_1('Unable to Load Tax Component<br/>');
            } else {
                if ((\JR::same($taxInterface->isValid_2($this->streetAddress, $storeFrontInterface), false))) {
                    $stringBuffer->append_1('Unable to validate address with Tax Component<br/>');
                }
            }
            $billingAddressesEntity = (new \org\allbinary\data\tables\user\address\shipping\ShippingAddressesEntity())->jinit_ShippingAddressesEntity_1($this->getWeblisketSession_0()->getUserName_0());
            $streetAddressList = $billingAddressesEntity->get_0();
            $size = $streetAddressList->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $aStreetAddress = $streetAddressList->get_1($index);
                if ((\JS::compareTo_1($aStreetAddress->getName_0(), \org\allbinary\business\user\address\ShippingAddressData::$TAX) == 0)) {
                    $stringBuffer->append_1('Not a valid tax location<br/>');
                }
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN76144) {
            $jcN76144 = \JR::caught($jxN76144);
            if (($jcN76144 instanceof \java\lang\Exception)) {
                $e = $jcN76144;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to create validateInfo', $this, 'validationInfo()', $e);
            }
            return 'Error Creating ValidationInfo';
            } else {
                throw $jxN76144;
            }
        }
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

\views\generic\address\shipping\AddTaxValidationView::jclinit();

