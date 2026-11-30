<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class ShippingHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_ShippingHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_ShippingHelperFactory) {
            return;
        }
        self::$jci_ShippingHelperFactory = true;
    }

    public function initFields_ShippingHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ShippingHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_ShippingHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\ShippingHelper())->jinit_ShippingHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69208) {
            $jcN69208 = \JR::caught($jxN69208);
            if (($jcN69208 instanceof \java\lang\Exception)) {
                $e = $jcN69208;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69208;
            }
        }
    }
}

\admin\taghelpers\ShippingHelperFactory::jclinit();

