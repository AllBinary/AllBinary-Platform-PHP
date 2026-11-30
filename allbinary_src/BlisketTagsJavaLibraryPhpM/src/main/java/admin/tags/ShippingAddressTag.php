<?php
// Generated Code Do Not Modify
namespace admin\tags;

class ShippingAddressTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public $value = null;
    public static $jci_ShippingAddressTag = false;

    public static function jclinit() {
        if (self::$jci_ShippingAddressTag) {
            return;
        }
        self::$jci_ShippingAddressTag = true;
    }

    public function initFields_ShippingAddressTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingAddressTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_ShippingAddressTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\ShippingAddressHelperFactory())->jinit_ShippingAddressHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\ShippingAddressHelperFactory())->jinit_ShippingAddressHelperFactory_0());
        return $this;
    }
    public function setValue_1($value) {
        $this->value = $value;
    }
    public function set_0() {
        try {
            $anyType = (new \admin\taghelpers\ShippingAddressHelperFactory())->jinit_ShippingAddressHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('set', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70022) {
            $jcN70022 = \JR::caught($jxN70022);
            if (($jcN70022 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70022;
            throw \JR::t($e);
            } else if (($jcN70022 instanceof \java\lang\Exception)) {
                $e = $jcN70022;
            $error = 'Failed to set Shipping Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'set()', $e);
            }
            return $error;
            } else {
                throw $jxN70022;
            }
        }
    }
    public function setToBillingAddress_0() {
        try {
            $anyType = (new \admin\taghelpers\ShippingAddressHelperFactory())->jinit_ShippingAddressHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('setToBillingAddress', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70560) {
            $jcN70560 = \JR::caught($jxN70560);
            if (($jcN70560 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70560;
            throw \JR::t($e);
            } else if (($jcN70560 instanceof \java\lang\Exception)) {
                $e = $jcN70560;
            $error = 'Failed Setting Shipping address to Billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setShippingAddressToBillingAddress()', $e);
            }
            return $error;
            } else {
                throw $jxN70560;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\address\ShippingAddressData::$SELECT) == 0)) {
                        $this->set_0();
                        return $this->EVAL_BODY_INCLUDE;
                    } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\address\ShippingAddressData::$SETTOBILLINGADDRESS) == 0)) {
                        $this->setToBillingAddress_0();
                    } else {
                        return parent::doStartTag_0();
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71098) {
            $jcN71098 = \JR::caught($jxN71098);
            if (($jcN71098 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71098;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71098 instanceof \java\lang\Exception)) {
                $e = $jcN71098;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71098;
            }
        }
    }
}

\admin\tags\ShippingAddressTag::jclinit();

