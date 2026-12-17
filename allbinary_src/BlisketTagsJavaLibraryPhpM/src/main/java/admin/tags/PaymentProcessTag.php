<?php
// Generated Code Do Not Modify
namespace admin\tags;

class PaymentProcessTag extends \tags\StoreValidationTransformTag {
    public $logUtil = null;
    public static $jci_PaymentProcessTag = false;

    public static function jclinit() {
        if (self::$jci_PaymentProcessTag) {
            return;
        }
        self::$jci_PaymentProcessTag = true;
    }

    public function initFields_PaymentProcessTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PaymentProcessTag_0() {
        $this->jinit_StoreValidationTransformTag_0();
        $this->initFields_PaymentProcessTag();
        return $this;
    }
    public function process_0() {
        try {
            $anyType = (new \admin\taghelpers\PaymentProcessHelperFactory())->jinit_PaymentProcessHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2($this->commonStrings->PROCESS, null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70233) {
            $jcN70233 = \JR::caught($jxN70233);
            if (($jcN70233 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70233;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->LICENSINGERROR)) {
                $this->logUtil->put_4('LicensingException', $this, $this->commonStrings->PROCESS, $e);
            }
            throw \JR::t($e);
            } else if (($jcN70233 instanceof \java\lang\Exception)) {
                $e = $jcN70233;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAGERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->PROCESS, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70233;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ((((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$AUTHORIZEORDEREVALBODYONERROR) == 0) || (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$AUTHORIZEORDERANDEVALBODY) == 0)) || (\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$AUTHORIZEFORMEVALBODYONERROR) == 0))) {
                $this->pageContext->getOut_0()->print_1((\JR::str($this->process_0()) . '<br />'));
                if ((\JV::compareTo_1($this->getCommand_0(), \org\allbinary\globals\GLOBALS2::$AUTHORIZEORDEREVALBODYONERROR) == 0)) {
                    return $this->SKIP_BODY;
                } else {
                    return $this->EVAL_BODY_INCLUDE;
                }
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No Such Payment Processing Command'));
            }
        } catch (\Throwable $jxN70897) {
            $jcN70897 = \JR::caught($jxN70897);
            if (($jcN70897 instanceof \java\lang\Exception)) {
                $e = $jcN70897;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN70897;
            }
        }
    }
}

\admin\tags\PaymentProcessTag::jclinit();

