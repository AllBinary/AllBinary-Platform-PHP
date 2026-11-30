<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class OrderHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_OrderHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_OrderHelperFactory) {
            return;
        }
        self::$jci_OrderHelperFactory = true;
    }

    public function initFields_OrderHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OrderHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_OrderHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\OrderHelper())->jinit_OrderHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69248) {
            $jcN69248 = \JR::caught($jxN69248);
            if (($jcN69248 instanceof \java\lang\Exception)) {
                $e = $jcN69248;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69248;
            }
        }
    }
}

\admin\taghelpers\OrderHelperFactory::jclinit();

