<?php
// Generated Code Do Not Modify
namespace tags;

class XmlValidationTransformTag extends \tags\TransformTag {
    public $logUtil = null;
    public static $jci_XmlValidationTransformTag = false;

    public static function jclinit() {
        if (self::$jci_XmlValidationTransformTag) {
            return;
        }
        self::$jci_XmlValidationTransformTag = true;
    }

    public function initFields_XmlValidationTransformTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_XmlValidationTransformTag_0() {
        $this->jinit_TransformTag_0();
        $this->initFields_XmlValidationTransformTag();
        return $this;
    }
    public function isValid_0() {
        try {
            $helperClass = \JR::getClass($this->getHelper_0());
            $method = $helperClass->getMethod_2($this->commonStrings->IS_VALID, null);
            $result = $method->invoke_2($this->getHelper_0(), null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN69675) {
            $jcN69675 = \JR::caught($jxN69675);
            if (($jcN69675 instanceof \java\lang\Exception)) {
                $e = $jcN69675;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->IS_VALID, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69675;
            }
        }
    }
    public function doStartTag_0() {
        try {
            $this->setHelper_0();
            if ($this->isValid_0()) {
                parent::doStartTag_0();
                return $this->EVAL_BODY_INCLUDE;
            } else {
                parent::doStartTag_0();
                return $this->SKIP_BODY;
            }
        } catch (\Throwable $jxN70107) {
            $jcN70107 = \JR::caught($jxN70107);
            if (($jcN70107 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70107;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN70107 instanceof \java\lang\Exception)) {
                $e = $jcN70107;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN70107;
            }
        }
    }
}

\tags\XmlValidationTransformTag::jclinit();

