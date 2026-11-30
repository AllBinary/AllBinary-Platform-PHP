<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class ShippingAddressHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_ShippingAddressHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_ShippingAddressHelperFactory) {
            return;
        }
        self::$jci_ShippingAddressHelperFactory = true;
    }

    public function initFields_ShippingAddressHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingAddressHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_ShippingAddressHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\ShippingAddressHelper())->jinit_ShippingAddressHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69210) {
            $jcN69210 = \JR::caught($jxN69210);
            if (($jcN69210 instanceof \java\lang\Exception)) {
                $e = $jcN69210;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69210;
            }
        }
    }
}

\admin\taghelpers\ShippingAddressHelperFactory::jclinit();

