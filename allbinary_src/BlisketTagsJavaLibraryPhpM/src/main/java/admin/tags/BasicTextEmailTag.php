<?php
// Generated Code Do Not Modify
namespace admin\tags;

class BasicTextEmailTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $subject = null;
    public $body = null;
    public static $jci_BasicTextEmailTag = false;

    public static function jclinit() {
        if (self::$jci_BasicTextEmailTag) {
            return;
        }
        self::$jci_BasicTextEmailTag = true;
    }

    public function initFields_BasicTextEmailTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicTextEmailTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_BasicTextEmailTag();
        return $this;
    }
    public function setSubject_1($value) {
        $this->subject = $value;
    }
    public function setBody_1($value) {
        $this->body = $value;
    }
    public function send_0() {
        try {
            $propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
            $propertiesHashMap->put_2('Subject', $this->subject);
            $propertiesHashMap->put_2('Body', $this->body);
            $anyType = (new \admin\taghelpers\BasicTextEmailHelperFactory())->jinit_BasicTextEmailHelperFactory_0()->getInstance_2($propertiesHashMap, $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('send', null);
            $method->invoke_2($anyType, null);
            return 'Email Sent';
        } catch (\Throwable $jxN70229) {
            $jcN70229 = \JR::caught($jxN70229);
            if (($jcN70229 instanceof \java\lang\Exception)) {
                $e = $jcN70229;
            $error = 'Failed to Send Email.';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'send()', $e);
            }
            return $error;
            } else {
                throw $jxN70229;
            }
        }
    }
    public function doStartTag_0() {
        try {
            $this->pageContext->getOut_0()->print_1($this->send_0());
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN70766) {
            $jcN70766 = \JR::caught($jxN70766);
            if (($jcN70766 instanceof \java\lang\Exception)) {
                $e = $jcN70766;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN70766;
            }
        }
    }
}

\admin\tags\BasicTextEmailTag::jclinit();

