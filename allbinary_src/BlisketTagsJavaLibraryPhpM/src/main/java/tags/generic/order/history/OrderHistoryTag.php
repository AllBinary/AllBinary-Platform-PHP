<?php
// Generated Code Do Not Modify
namespace tags\generic\order\history;

class OrderHistoryTag extends \tags\StoreValidationTransformTag {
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
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_OrderHistoryTag();
        return $this;
    }
    public function setStatus_1($value) {
        $this->status = $value;
    }
    public function setOrderStatus_0() {
        try {
            $anyType = (new \taghelpers\OrderHistoryHelperFactory())->jinit_OrderHistoryHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2('setOrderStatus', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70847) {
            $jcN70847 = \JR::caught($jxN70847);
            if (($jcN70847 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70847;
            throw \JR::t($e);
            } else if (($jcN70847 instanceof \java\lang\Exception)) {
                $e = $jcN70847;
            $error = 'Failed to view order table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setOrderStatus()', $e);
            }
            return $error;
            } else {
                throw $jxN70847;
            }
        }
    }
    public function doStartTag_0() {
        try {
            $this->setName_1('Basic Order History View');
            $this->setObjectFile_1('views.generic.order.history.ValidationView');
            if (($this->getCommand_0() !== null)) {
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$SETSTATUS) == 0)) {
                    $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\user\commerce\inventory\order\OrderHistoryData::$STATUS, $this->status);
                    $this->pageContext->getOut_0()->print_1($this->setOrderStatus_0());
                } else if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$VIEW) == 0)) {
                } else {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('No Such View Command: ' . \JR::str($this->getCommand_0()))));
                }
                return parent::doStartTag_0();
            }
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Command Null'));
        } catch (\Throwable $jxN71386) {
            $jcN71386 = \JR::caught($jxN71386);
            if (($jcN71386 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71386;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71386 instanceof \java\lang\Exception)) {
                $e = $jcN71386;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71386;
            }
        }
    }
}

\tags\generic\order\history\OrderHistoryTag::jclinit();

