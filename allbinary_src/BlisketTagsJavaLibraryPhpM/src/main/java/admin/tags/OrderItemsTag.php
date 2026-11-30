<?php
// Generated Code Do Not Modify
namespace admin\tags;

class OrderItemsTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public $status = null;
    public static $jci_OrderItemsTag = false;

    public static function jclinit() {
        if (self::$jci_OrderItemsTag) {
            return;
        }
        self::$jci_OrderItemsTag = true;
    }

    public function initFields_OrderItemsTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderItemsTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_OrderItemsTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\OrderItemsHelperFactory())->jinit_OrderItemsHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\OrderItemsRequestHelperFactory())->jinit_OrderItemsRequestHelperFactory_0());
        return $this;
    }
    public function setStatus_1($value) {
        $this->status = $value;
    }
    public function setOrderStatus_0() {
        try {
            $anyType = (new \admin\taghelpers\OrderItemsRequestHelperFactory())->jinit_OrderItemsRequestHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            if (($this->status === null)) {
                $helperClass = \JR::getClass($anyType);
                $method = $helperClass->getMethod_2('setOrderStatus', null);
                $result = $method->invoke_2($anyType, null);
                return $result;
            } else {
                $helperClass = \JR::getClass($anyType);
                $methodParams = \JR::arr([\JR::getClass($this->status)]);
                $method = $helperClass->getMethod_2('setOrderStatus', $methodParams);
                $methodArgs = \JR::arr([$this->status]);
                $result = $method->invoke_2($anyType, $methodArgs);
                return $result;
            }
        } catch (\Throwable $jxN70205) {
            $jcN70205 = \JR::caught($jxN70205);
            if (($jcN70205 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70205;
            throw \JR::t($e);
            } else if (($jcN70205 instanceof \java\lang\Exception)) {
                $e = $jcN70205;
            $error = ('Failed to set Order status to: ' . \JR::s($this->status));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setOrderStatus()', $e);
            }
            return $error;
            } else {
                throw $jxN70205;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS, $this->status);
                    if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SETSTATUS) == 0)) {
                        $this->pageContext->getOut_0()->print_1($this->setOrderStatus_0());
                    } else {
                        return parent::doStartTag_0();
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71091) {
            $jcN71091 = \JR::caught($jxN71091);
            if (($jcN71091 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71091;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71091 instanceof \java\lang\Exception)) {
                $e = $jcN71091;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71091;
            }
        }
    }
}

\admin\tags\OrderItemsTag::jclinit();

