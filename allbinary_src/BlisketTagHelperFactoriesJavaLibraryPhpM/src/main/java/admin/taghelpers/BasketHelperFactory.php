<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class BasketHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_BasketHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_BasketHelperFactory) {
            return;
        }
        self::$jci_BasketHelperFactory = true;
    }

    public function initFields_BasketHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasketHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_BasketHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\BasketHelper())->jinit_BasketHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN69242) {
            $jcN69242 = \JR::caught($jxN69242);
            if (($jcN69242 instanceof \java\lang\Exception)) {
                $e = $jcN69242;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN69242;
            }
        }
    }
}

\admin\taghelpers\BasketHelperFactory::jclinit();

