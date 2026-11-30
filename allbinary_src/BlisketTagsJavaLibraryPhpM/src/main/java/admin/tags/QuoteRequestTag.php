<?php
// Generated Code Do Not Modify
namespace admin\tags;

class QuoteRequestTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public $storeName = null;
    public static $jci_QuoteRequestTag = false;

    public static function jclinit() {
        if (self::$jci_QuoteRequestTag) {
            return;
        }
        self::$jci_QuoteRequestTag = true;
    }

    public function initFields_QuoteRequestTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_QuoteRequestTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_QuoteRequestTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\QuoteHelperFactory())->jinit_QuoteHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\QuoteRequestHelperFactory())->jinit_QuoteRequestHelperFactory_0());
        return $this;
    }
    public function setStoreName_1($storeName) {
        $this->storeName = $storeName;
    }
    public function email_0() {
        try {
            $anyType = (new \admin\taghelpers\QuoteHelperFactory())->jinit_QuoteHelperFactory_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $helperClass = \JR::getClass($anyType);
            $method = $helperClass->getMethod_2('email', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70176) {
            $jcN70176 = \JR::caught($jxN70176);
            if (($jcN70176 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70176;
            throw \JR::t($e);
            } else if (($jcN70176 instanceof \java\lang\Exception)) {
                $e = $jcN70176;
            $error = 'Failed to send QuoteRequest emails';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'sendEmail()', $e);
            }
            return $error;
            } else {
                throw $jxN70176;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (($this->getCommand_0() !== null)) {
                $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
                if ((\JV::compareTo_1($this->getCommand_0(), 'EMAIL') == 0)) {
                    $this->email_0();
                    return $this->EVAL_BODY_INCLUDE;
                } else {
                    return parent::doStartTag_0();
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN70711) {
            $jcN70711 = \JR::caught($jxN70711);
            if (($jcN70711 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70711;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN70711 instanceof \java\lang\Exception)) {
                $e = $jcN70711;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN70711;
            }
        }
    }
}

\admin\tags\QuoteRequestTag::jclinit();

