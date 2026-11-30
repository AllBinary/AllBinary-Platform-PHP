<?php
// Generated Code Do Not Modify
namespace admin\tags;

class OrderHistoryTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public $status = null;
    public static $jci_OrderHistoryTag = false;

    public static function jclinit() {
        if (self::$jci_OrderHistoryTag) {
            return;
        }
        self::$jci_OrderHistoryTag = true;
    }

    public function initFields_OrderHistoryTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderHistoryTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_OrderHistoryTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\OrderHistoryHelperFactory())->jinit_OrderHistoryHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\OrderHistoryRequestHelperFactory())->jinit_OrderHistoryRequestHelperFactory_0());
        return $this;
    }
    public function setStatus_1($value) {
        $this->status = $value;
    }
    public function setOrderStatus_0() {
        try {
            $request = $this->pageContext->getRequest_0();
            $anyType = (new \admin\taghelpers\OrderHistoryRequestHelperFactory())->jinit_OrderHistoryRequestHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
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
        } catch (\Throwable $jxN70230) {
            $jcN70230 = \JR::caught($jxN70230);
            if (($jcN70230 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70230;
            throw \JR::t($e);
            } else if (($jcN70230 instanceof \java\lang\Exception)) {
                $e = $jcN70230;
            $error = 'Failed to set Order Status';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setOrderStatus()', $e);
            }
            return $error;
            } else {
                throw $jxN70230;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS, $this->status);
                    if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SETSTATUS) == 0)) {
                        $this->setOrderStatus_0();
                    } else {
                        return parent::doStartTag_0();
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71155) {
            $jcN71155 = \JR::caught($jxN71155);
            if (($jcN71155 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71155;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71155 instanceof \java\lang\Exception)) {
                $e = $jcN71155;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71155;
            }
        }
    }
}

\admin\tags\OrderHistoryTag::jclinit();

