<?php
// Generated Code Do Not Modify
namespace admin\tags;

class ShippingTag extends \tags\CustomTagSupport {
    public $logUtil = null;
    public $command = null;
    public $storeName = null;
    public $propertiesHashMap = null;
    public static $jci_ShippingTag = false;

    public static function jclinit() {
        if (self::$jci_ShippingTag) {
            return;
        }
        self::$jci_ShippingTag = true;
    }

    public function initFields_ShippingTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingTag_0() {
        $this->jinit_CustomTagSupport_0();
        $this->initFields_ShippingTag();
        return $this;
    }
    public function setCommand_1($command) {
        $this->command = $command;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
    }
    public function setShippingType_0() {
        try {
            $anyType = (new \admin\taghelpers\ShippingHelperFactory())->jinit_ShippingHelperFactory_0()->getInstance_2($this->propertiesHashMap, $this->pageContext);
            $addressHelperClass = \JR::getClass($anyType);
            $method = $addressHelperClass->getMethod_2('setShippingType', null);
            $result = $method->invoke_2($anyType, null);
            return $result;
        } catch (\Throwable $jxN71208) {
            $jcN71208 = \JR::caught($jxN71208);
            if (($jcN71208 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71208;
            throw \JR::t($e);
            } else if (($jcN71208 instanceof \java\lang\Exception)) {
                $e = $jcN71208;
            $error = 'Failed to view Shipping Type';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setShippingType()', $e);
            }
            return $error;
            } else {
                throw $jxN71208;
            }
        }
    }
    public function doStartTag_0() {
        try {
            if (($this->command !== null)) {
                $this->propertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
                $this->propertiesHashMap->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
                if ((\JS::compareTo_1($this->command, \org\allbinary\globals\GLOBALS2::$SETSHIPPINGTYPE) == 0)) {
                    $this->setShippingType_0();
                }
            }
            return static::$SKIP_BODY;
        } catch (\Throwable $jxN71746) {
            $jcN71746 = \JR::caught($jxN71746);
            if (($jcN71746 instanceof \org\allbinary\logic\system\security\licensing\LicensingException)) {
                $e = $jcN71746;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagLicensingRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else if (($jcN71746 instanceof \java\lang\Exception)) {
                $e = $jcN71746;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71746;
            }
        }
    }
}

\admin\tags\ShippingTag::jclinit();

