<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class StoreFrontHelperFactory extends \admin\taghelpers\TagHelperFactory {
    public $logUtil = null;
    public static $jci_StoreFrontHelperFactory = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontHelperFactory) {
            return;
        }
        self::$jci_StoreFrontHelperFactory = true;
    }

    public function initFields_StoreFrontHelperFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontHelperFactory_0() {
        $this->jinit_TagHelperFactory_0();
        $this->initFields_StoreFrontHelperFactory();
        return $this;
    }
    public function getInstance_2($hashMap, $pageContext) {
        try {
            return (new \admin\taghelpers\StoreFrontHelper())->jinit_StoreFrontHelper_2($hashMap, $pageContext);
        } catch (\Throwable $jxN68873) {
            $jcN68873 = \JR::caught($jxN68873);
            if (($jcN68873 instanceof \java\lang\Exception)) {
                $e = $jcN68873;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->GET_INSTANCE, $e);
            }
            return null;
            } else {
                throw $jxN68873;
            }
        }
    }
}

\admin\taghelpers\StoreFrontHelperFactory::jclinit();

