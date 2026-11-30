<?php
// Generated Code Do Not Modify
namespace admin\tags;

class BillingAddressTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public $value = null;
    public static $jci_BillingAddressTag = false;

    public static function jclinit() {
        if (self::$jci_BillingAddressTag) {
            return;
        }
        self::$jci_BillingAddressTag = true;
    }

    public function initFields_BillingAddressTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BillingAddressTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_BillingAddressTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\BillingAddressHelperFactory())->jinit_BillingAddressHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\BillingAddressHelperFactory())->jinit_BillingAddressHelperFactory_0());
        return $this;
    }
    public function setValue_1($value) {
        $this->value = $value;
    }
    public function set_0() {
        try {
            $anyType = (new \admin\taghelpers\BillingAddressHelperFactory())->jinit_BillingAddressHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('set', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70032) {
            $jcN70032 = \JR::caught($jxN70032);
            if (($jcN70032 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70032;
            throw \JR::t($e);
            } else if (($jcN70032 instanceof \java\lang\Exception)) {
                $e = $jcN70032;
            $error = 'Failed to set billing Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'set()', $e);
            }
            return $error;
            } else {
                throw $jxN70032;
            }
        }
    }
    public function setToShippingAddress_0() {
        try {
            $anyType = (new \admin\taghelpers\BillingAddressHelperFactory())->jinit_BillingAddressHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('setToShippingAddress', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70570) {
            $jcN70570 = \JR::caught($jxN70570);
            if (($jcN70570 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70570;
            throw \JR::t($e);
            } else if (($jcN70570 instanceof \java\lang\Exception)) {
                $e = $jcN70570;
            $error = 'Failed to Set Billing address to Shipping Address';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setToShippingAddress()', $e);
            }
            return $error;
            } else {
                throw $jxN70570;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\address\BillingAddressData::$SELECT) == 0)) {
                        $this->set_0();
                        return $this->EVAL_BODY_INCLUDE;
                    } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\address\BillingAddressData::$SETTOSHIPPINGADDRESS) == 0)) {
                        $this->setToShippingAddress_0();
                    } else {
                        return parent::doStartTag_0();
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71108) {
            $jcN71108 = \JR::caught($jxN71108);
            if (($jcN71108 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71108;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71108 instanceof \java\lang\Exception)) {
                $e = $jcN71108;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71108;
            }
        }
    }
}

\admin\tags\BillingAddressTag::jclinit();

