<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class ShippingHelper extends \admin\taghelpers\TagHelper {
    public $logUtil = null;
    public $weblisketSession = null;
    public $storeFrontInterface = null;
    public $propertiesHashMap = null;
    public $pageContext = null;
    public $request = null;
    public $shippingType = null;
    public static $jci_ShippingHelper = false;

    public static function jclinit() {
        if (self::$jci_ShippingHelper) {
            return;
        }
        self::$jci_ShippingHelper = true;
    }

    public function initFields_ShippingHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingHelper_2($hashMap, $pageContext) {
        $this->jinit_TagHelper_0();
        $this->initFields_ShippingHelper();
        $this->pageContext = $pageContext;
        $this->request = $pageContext->getRequest_0();
        $storeName = $hashMap->get_1(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME);
        if (($storeName !== null)) {
            $this->storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
        }
        $this->weblisketSession = (new \org\allbinary\logic\communication\http\request\session\WeblisketSession())->jinit_WeblisketSession_2($hashMap, $pageContext);
        $this->getFormData_0();
        return $this;
    }
    public function getFormData_0() {
        $this->shippingType = $this->request->getParameter_1(\org\allbinary\business\user\commerce\shipping\ShippingMethodData::$NAME);
    }
    public function setShippingType_0() {
        try {
            $success = 'Successfully Set Shipping Type';
            $order = $this->weblisketSession->getOrder_0();
            $order->setShippingMethod_1($this->shippingType);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'setShippingType()');
            }
            return $success;
        } catch (\Throwable $jxN71254) {
            $jcN71254 = \JR::caught($jxN71254);
            if (($jcN71254 instanceof \java\lang\Exception)) {
                $e = $jcN71254;
            $error = 'Failed to view Shipping Type';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'setShippingType()', $e);
            }
            return $error;
            } else {
                throw $jxN71254;
            }
        }
    }
}

\admin\taghelpers\ShippingHelper::jclinit();

