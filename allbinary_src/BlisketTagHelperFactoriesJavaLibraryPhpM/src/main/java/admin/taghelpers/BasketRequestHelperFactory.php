<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasketRequestHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_BasketRequestHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_BasketRequestHelperFactory) {
            return;
        }
        self::$jci_BasketRequestHelperFactory = true;
    }

    public function initFields_BasketRequestHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasketRequestHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_BasketRequestHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\BasketRequestHelper())->jinit_BasketRequestHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69444) {
            $jcN69444 = \JR::caught($jxN69444);
            if (($jcN69444 instanceof \java\lang\Exception)) {
                $e = $jcN69444;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69444;
            }
        }
    }
}

\admin\taghelpers\BasketRequestHelperFactory::jclinit();

