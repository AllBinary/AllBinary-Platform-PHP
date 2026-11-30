<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class UpdateOrderHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_UpdateOrderHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_UpdateOrderHelperFactory) {
            return;
        }
        self::$jci_UpdateOrderHelperFactory = true;
    }

    public function initFields_UpdateOrderHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UpdateOrderHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_UpdateOrderHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\UpdateOrderHelper())->jinit_UpdateOrderHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68641) {
            $jcN68641 = \JR::caught($jxN68641);
            if (($jcN68641 instanceof \java\lang\Exception)) {
                $e = $jcN68641;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68641;
            }
        }
    }
}

\admin\taghelpers\UpdateOrderHelperFactory::jclinit();

