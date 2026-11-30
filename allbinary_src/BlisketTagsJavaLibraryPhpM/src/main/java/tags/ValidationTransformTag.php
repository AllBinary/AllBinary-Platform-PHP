<?php
// Generated Code Do Not Modify
namespace tags;

class ValidationTransformTag extends \tags\TransformTag {
    public $logUtil = null;
    public $xslFile = null;
    public $logic = false;
    public static $jci_ValidationTransformTag = false;

    public static function jclinit() {
        if (self::$jci_ValidationTransformTag) {
            return;
        }
        self::$jci_ValidationTransformTag = true;
    }

    public function initFields_ValidationTransformTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ValidationTransformTag_0() {
        $this->jinit_TransformTag_1((new \taghelpers\ValidatedViewHelperFactory())->jinit_ValidatedViewHelperFactory_0());
        $this->initFields_ValidationTransformTag();
        $this->logic = true;
        return $this;
    }
    public function setXsl_1($value) {
        $this->xslFile = $value;
        $this->setTemplateFile_1($this->xslFile);
    }
    public function setLogic_1($logic) {
        $this->logic = $logic;
    }
    public function isValid_0() {
        try {
            $helperClass = \JR::getClass($this->getHelper_0());
            $method = $helperClass->getMethod_2($this->commonStrings->IS_VALID, null);
            $result = $method->invoke_2($this->getHelper_0(), null);
            return \JN::booleanValue_0($result);
        } catch (\Throwable $jxN70125) {
            $jcN70125 = \JR::caught($jxN70125);
            if (($jcN70125 instanceof \java\lang\Exception)) {
                $e = $jcN70125;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->IS_VALID, $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70125;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $addressHelperClass = \JR::getClass($this->getHelper_0());
            $method = $addressHelperClass->getMethod_2('validationInfo', null);
            $result = $method->invoke_2($this->getHelper_0(), null);
            return $result;
        } catch (\Throwable $jxN70557) {
            $jcN70557 = \JR::caught($jxN70557);
            if (($jcN70557 instanceof \java\lang\Exception)) {
                $e = $jcN70557;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'validationInfo()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70557;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $request = $this->pageContext->getRequest_0();
                $stringBuffer->append_1('ValidationViewTag Start For: ');
                $stringBuffer->append_1($this->getName_0());
                $stringBuffer->append_1("\nView FIle: ");
                $stringBuffer->append_1($this->getObjectFile_0());
                $stringBuffer->append_1("\nRequest URI: ");
                $stringBuffer->append_1($request->getRequestURI_0());
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->tagStrings->DO_START_TAG);
            }
            $this->setHelper_0();
            if ($this->isValid_0()) {
                parent::doStartTag_0();
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('View File: ');
                    $stringBuffer->append_1($this->getObjectFile_0());
                    $stringBuffer->append_1("\nLogic includes body if true=");
                    $stringBuffer->appendboolean_1($this->logic);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->tagStrings->DO_START_TAG);
                }
                if ($this->logic) {
                    return static::$EVAL_BODY_INCLUDE;
                } else {
                    return static::$SKIP_BODY;
                }
            } else {
                $this->pageContext->getOut_0()->print_1($this->validationInfo_0());
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('View File: ');
                    $stringBuffer->append_1($this->getObjectFile_0());
                    $stringBuffer->append_1("\nisValid()=false");
                    $stringBuffer->append_1("\nLogic skips body if true=");
                    $stringBuffer->appendboolean_1($this->logic);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->tagStrings->DO_START_TAG);
                }
                if ($this->logic) {
                    return static::$SKIP_BODY;
                } else {
                    return static::$EVAL_BODY_INCLUDE;
                }
            }
        } catch (\Throwable $jxN70958) {
            $jcN70958 = \JR::caught($jxN70958);
            if (($jcN70958 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70958;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN70958 instanceof \java\lang\Exception)) {
                $e = $jcN70958;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN70958;
            }
        }
    }
    public function doEndTag_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3('Tag Ended', $this, 'doEndTag');
        }
        $this->logic = true;
        return parent::doEndTag_0();
    }
}

\tags\ValidationTransformTag::jclinit();

