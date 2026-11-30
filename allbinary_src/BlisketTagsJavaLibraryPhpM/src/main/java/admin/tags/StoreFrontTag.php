<?php
// Generated Code Do Not Modify
namespace admin\tags;

class StoreFrontTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $command = null;
    public $storeName = null;
    public $propertiesHashMap = null;
    public static $jci_StoreFrontTag = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontTag) {
            return;
        }
        self::$jci_StoreFrontTag = true;
    }

    public function initFields_StoreFrontTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_StoreFrontTag();
        return $this;
    }
    public function setCommand_1($command) {
        $this->command = $command;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function getCurrentLocation_0() {
        try {
            $anyType = (new \admin\taghelpers\StoreFrontHelperFactory())->jinit_StoreFrontHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('getCurrentLocation', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN70916) {
            $jcN70916 = \JR::caught($jxN70916);
            if (($jcN70916 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN70916;
            throw \JR::t($e);
            } else if (($jcN70916 instanceof \java\lang\Exception)) {
                $e = $jcN70916;
            $error = 'Failed to retrieve current location';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getCurrentLocation()', $e);
            }
            return $error;
            } else {
                throw $jxN70916;
            }
        }
    }
    public function getCurrentHomeLocation_0() {
        try {
            $anyType = (new \admin\taghelpers\StoreFrontHelperFactory())->jinit_StoreFrontHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $method = \JR::getClass($anyType)->getMethod_2('getCurrentHomeLocation', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN71419) {
            $jcN71419 = \JR::caught($jxN71419);
            if (($jcN71419 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71419;
            throw \JR::t($e);
            } else if (($jcN71419 instanceof \java\lang\Exception)) {
                $e = $jcN71419;
            $error = 'Failed to retrieve current home location';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getCurrentHomeLocation()', $e);
            }
            return $error;
            } else {
                throw $jxN71419;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (($this->command !== null)) {
                $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                $this->propertiesHashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
                if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$GETCURRENTLOCATION) == 0)) {
                    $this->pageContext->getOut_0()->print_1($this->getCurrentLocation_0());
                } else if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$GETCURRENTHOMELOCATION) == 0)) {
                    $this->pageContext->getOut_0()->print_1($this->getCurrentHomeLocation_0());
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71922) {
            $jcN71922 = \JR::caught($jxN71922);
            if (($jcN71922 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71922;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71922 instanceof \java\lang\Exception)) {
                $e = $jcN71922;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71922;
            }
        }
    }
}

\admin\tags\StoreFrontTag::jclinit();

