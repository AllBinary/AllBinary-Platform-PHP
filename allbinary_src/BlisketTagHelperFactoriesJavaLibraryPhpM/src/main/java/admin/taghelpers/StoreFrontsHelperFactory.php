<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StoreFrontsHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_StoreFrontsHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontsHelperFactory) {
            return;
        }
        self::$jci_StoreFrontsHelperFactory = true;
    }

    public function initFields_StoreFrontsHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontsHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_StoreFrontsHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\StoreFrontsHelper())->jinit_StoreFrontsHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68674) {
            $jcN68674 = \JR::caught($jxN68674);
            if (($jcN68674 instanceof \java\lang\Exception)) {
                $e = $jcN68674;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68674;
            }
        }
    }
}

\admin\taghelpers\StoreFrontsHelperFactory::jclinit();

