<?php
// Generated Code Do Not Modify
namespace admin\tags;

class OrderTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $command = null;
    public $storeName = null;
    public $propertiesHashMap = null;
    public static $jci_OrderTag = false;

    public static function jclinit() {
        if (self::$jci_OrderTag) {
            return;
        }
        self::$jci_OrderTag = true;
    }

    public function initFields_OrderTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_OrderTag();
        return $this;
    }
    public function setCommand_1($command) {
        $this->command = $command;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function process_0() {
        try {
            $anyType = (new \admin\taghelpers\OrderHelperFactory())->jinit_OrderHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2($this->commonStrings->PROCESS, null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN71585) {
            $jcN71585 = \JR::caught($jxN71585);
            if (($jcN71585 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71585;
            throw \JR::t($e);
            } else if (($jcN71585 instanceof \java\lang\Exception)) {
                $e = $jcN71585;
            $error = 'Failed to Process Order: ';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            }
            return $error;
            } else {
                throw $jxN71585;
            }
        }
    }
    public function setPaymentGateway_0() {
        try {
            $anyType = (new \admin\taghelpers\OrderHelperFactory())->jinit_OrderHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('setPaymentGateway', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN72150) {
            $jcN72150 = \JR::caught($jxN72150);
            if (($jcN72150 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72150;
            throw \JR::t($e);
            } else if (($jcN72150 instanceof \java\lang\Exception)) {
                $e = $jcN72150;
            $error = 'Failed to setPaymentGateway for Order';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setPaymentGateway()', $e);
            }
            return false;
            } else {
                throw $jxN72150;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (($this->command !== null)) {
                $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                $this->propertiesHashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
                if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$PROCESS) == 0)) {
                    $this->process_0();
                } else if ((\JS::compareTo_1($this->command, \JV::toString_0(\org\allbinary\business\user\commerce\money\payment\gateway\PaymentGatewayData::$NAME)) == 0)) {
                    if ((\JR::same($this->setPaymentGateway_0(), true))) {
                        return \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE;
                    }
                }
            }
            return \javax\servlet\jsp\tagext\TagSupport::$SKIP_BODY;
        } catch (\Throwable $jxN72696) {
            $jcN72696 = \JR::caught($jxN72696);
            if (($jcN72696 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN72696;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN72696 instanceof \java\lang\Exception)) {
                $e = $jcN72696;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN72696;
            }
        }
    }
}

\admin\tags\OrderTag::jclinit();

