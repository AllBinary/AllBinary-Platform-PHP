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
        } catch (\Throwable $jxN69278) {
            $jcN69278 = \JR::caught($jxN69278);
            if (($jcN69278 instanceof \java\lang\Exception)) {
                $e = $jcN69278;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69278;
            }
        }
    }
}

\admin\taghelpers\OrderHelperFactory::jclinit();

