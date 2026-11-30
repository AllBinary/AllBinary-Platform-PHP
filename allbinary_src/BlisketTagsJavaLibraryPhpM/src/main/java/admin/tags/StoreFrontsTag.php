<?php
// Generated Code Do Not Modify
namespace admin\tags;

class StoreFrontsTag extends \admin\tags\TableTag {
    public $logUtil = null;
    public static $jci_StoreFrontsTag = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontsTag) {
            return;
        }
        self::$jci_StoreFrontsTag = true;
    }

    public function initFields_StoreFrontsTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontsTag_0() {
        $this->jinit_TableTag_0();
        $this->initFields_StoreFrontsTag();
        $this->setTagHelperFactory_1((new \admin\taghelpers\StoreFrontsHelperFactory())->jinit_StoreFrontsHelperFactory_0());
        $this->setTagRequestHelperFactory_1((new \admin\taghelpers\StoreFrontsRequestHelperFactory())->jinit_StoreFrontsRequestHelperFactory_0());
        return $this;
    }
    public function generateSelect_0() {
        try {
            $anyType = $this->getTagHelperFactoryInterface_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('generateSelect', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN69805) {
            $jcN69805 = \JR::caught($jxN69805);
            if (($jcN69805 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN69805;
            throw \JR::t($e);
            } else if (($jcN69805 instanceof \java\lang\Exception)) {
                $e = $jcN69805;
            $error = 'Failed to generate storefronts select';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'generateSelect()', $e);
            }
            return $error;
            } else {
                throw $jxN69805;
            }
        }
    }
    public function install_0() {
        try {
            $anyType = $this->getTagRequestHelperFactoryInterface_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('install', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70304) {
            $jcN70304 = \JR::caught($jxN70304);
            if (($jcN70304 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70304;
            throw \JR::t($e);
            } else if (($jcN70304 instanceof \java\lang\Exception)) {
                $e = $jcN70304;
            $error = 'Failed to generate storefronts select';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'generateSelect()', $e);
            }
            return $error;
            } else {
                throw $jxN70304;
            }
        }
    }
    public function sendStoreCreatedEmails_0() {
        try {
            $anyType = $this->getTagRequestHelperFactoryInterface_0()->getInstance_2($this->getPropertiesHashMap_0(), $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('sendStoreCreatedEmails', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70803) {
            $jcN70803 = \JR::caught($jxN70803);
            if (($jcN70803 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70803;
            throw \JR::t($e);
            } else if (($jcN70803 instanceof \java\lang\Exception)) {
                $e = $jcN70803;
            $error = 'Failed to send email';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'sendStoreCreatedEmails()', $e);
            }
            return $error;
            } else {
                throw $jxN70803;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if ($this->isEnabled_0()) {
                if (($this->getCommand_0() !== null)) {
                    $storeFrontData = \org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0();
                    if ((\JV::compareTo_1($this->getCommand_0(), $storeFrontData->SELECT) == 0)) {
                        $this->pageContext->getOut_0()->print_1($this->generateSelect_0());
                    } else if ((\JV::compareTo_1($this->getCommand_0(), $storeFrontData->INSTALL) == 0)) {
                        $this->getPropertiesHashMap_0()->put_2('current', $this->getCurrent_0());
                        $this->getPropertiesHashMap_0()->put_2('total', $this->getTotal_0());
                        if ((\JV::intValue_0($this->getCurrent_0()) == \JV::intValue_0($this->getTotal_0()))) {
                            return \javax\servlet\jsp\tagext\TagSupport::$EVAL_BODY_INCLUDE;
                        }
                        $this->install_0();
                    } else if ((\JV::compareTo_1($this->getCommand_0(), $storeFrontData->INSTALL_COMPLETE) == 0)) {
                        $this->sendStoreCreatedEmails_0();
                    } else {
                        return parent::doStartTag_0();
                    }
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71302) {
            $jcN71302 = \JR::caught($jxN71302);
            if (($jcN71302 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71302;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71302 instanceof \java\lang\Exception)) {
                $e = $jcN71302;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71302;
            }
        }
    }
}

\admin\tags\StoreFrontsTag::jclinit();

