<?php
// Generated Code Do Not Modify
namespace admin\tags;

class PaymentTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public $storeName = null;
    public $propertiesHashMap = null;
    public static $jci_PaymentTag = false;

    public static function jclinit() {
        if (self::$jci_PaymentTag) {
            return;
        }
        self::$jci_PaymentTag = true;
    }

    public function initFields_PaymentTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_PaymentTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\PaymentHelperFactory())->jinit_PaymentHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\PaymentHelperFactory())->jinit_PaymentHelperFactory_0());
        return $this;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function select_0() {
        try {
            $anyType = (new \admin\taghelpers\PaymentHelperFactory())->jinit_PaymentHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('select', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN71301) {
            $jcN71301 = \JR::caught($jxN71301);
            if (($jcN71301 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71301;
            throw \JR::t($e);
            } else if (($jcN71301 instanceof \java\lang\Exception)) {
                $e = $jcN71301;
            $error = 'Failed to select Payment';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'selectPayment()', $e);
            }
            return $error;
            } else {
                throw $jxN71301;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                $this->propertiesHashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
                if (($this->getCommand_0() !== null)) {
                    if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\commerce\money\payment\PaymentData::$SELECT) == 0)) {
                        $output = $this->select_0();
                        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGEXTRAOUTPUT)) {
                            $this->pageContext->getOut_0()->print_1((\JR::s($output) . '<br />'));
                        }
                        return $this->EVAL_BODY_INCLUDE;
                    } else {
                        return parent::doStartTag_0();
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71836) {
            $jcN71836 = \JR::caught($jxN71836);
            if (($jcN71836 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71836;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71836 instanceof \java\lang\Exception)) {
                $e = $jcN71836;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71836;
            }
        }
    }
}

\admin\tags\PaymentTag::jclinit();

